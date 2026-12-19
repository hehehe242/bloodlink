<?php

namespace App\Http\Controllers;

use App\Models\Hospital;
use App\Models\BloodStock; 
use App\Models\DispatchRequest; // <-- Required for the queue metrics
use Illuminate\Http\Request;

class WebDashboardController extends Controller
{
    /**
     * Display the Central Command Center Dashboard with Live Metrics.
     */
    public function index()
    {
        // 1. Get all hospitals for the dropdowns and matrix
        $hospitals = Hospital::with('bloodStocks')->get();

        // 2. Count Total Pending Requests
        $pendingRequestsCount = DispatchRequest::where('status', 'Pending')->count();

        // 3. Count Critical Alerts (Pending requests waiting for more than 15 minutes)
        $criticalAlertsCount = DispatchRequest::where('status', 'Pending')
            ->where('created_at', '<', now()->subMinutes(15))
            ->count();

        // 4. Count Total Blood Units across all hospitals
        $totalBloodUnits = BloodStock::sum('bags_available');

        // 5. Count Low Stock Alerts (Any blood type at any hospital with 5 or fewer bags)
        $lowStockCount = BloodStock::where('bags_available', '<=', 5)->count();

        // 6. Fetch the 5 most recent requests for the Live Feed table
        $recentRequests = DispatchRequest::with('user')->latest()->take(5)->get();

        // 7. Fetch the lowest stocks for the Critical Watchlist sidebar
        $criticalStocks = BloodStock::with('hospital')
            ->where('bags_available', '<=', 10) // Only show if 10 or fewer bags left
            ->orderBy('bags_available', 'asc')
            ->take(4)
            ->get();

        return view('dashboard', compact(
            'hospitals', 
            'pendingRequestsCount', 
            'criticalAlertsCount', 
            'totalBloodUnits', 
            'lowStockCount',
            'recentRequests',
            'criticalStocks'
        ));
    }

    /**
     * Loads database records specifically for the Inventory page
     */
    public function inventory()
    {
        // Pull all hospitals along with their inventories to fuel your grid views loop
        $hospitals = Hospital::with('bloodStocks')->get();
        
        return view('inventory', compact('hospitals'));
    }

    /**
     * Handle the submission payload data to modify blood bag inventories.
     * Supports standard web form redirects and asynchronous AJAX requests.
     */
    public function updateStock(Request $request)
    {
        // 1. ASYNC PIPELINE CHECK: If request lands via the interactive + / - buttons on the inventory grid
        if ($request->has('stock_id')) {
            $stock = BloodStock::find($request->stock_id);
            if ($stock) {
                $stock->bags_available += $request->bags;
                if ($stock->bags_available < 0) {
                    $stock->bags_available = 0;
                }
                $stock->save();
                
                // Return a quiet background response payload to avoid breaking the UI workflow layout
                return response()->json(['success' => true, 'new_stock' => $stock->bags_available]);
            }
            return response()->json(['success' => false, 'message' => 'Stock ID record tracking parameters not found.'], 404);
        }

        // 2. STANDARD FORM PIPELINE: Fallback handler for the dropdown dashboard submit elements
        $request->validate([
            'hospital_id' => 'required|exists:hospitals,id',
            'blood_type'  => 'required|string',
            'bags'        => 'required|integer'
        ]);

        $stock = BloodStock::where('hospital_id', $request->hospital_id)
                           ->where('blood_type', $request->blood_type)
                           ->first();

        if ($stock) {
            $stock->bags_available += $request->bags;
            
            if ($stock->bags_available < 0) {
                $stock->bags_available = 0;
            }
            
            $stock->save();
            
            return redirect()->back()->with('success', 'Stock inventory transaction logged successfully!');
        }

        return redirect()->back()->with('error', 'Target blood type entity record tracking parameters not found.');
    }
}