<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Master_order;
use App\Models\Master_Customer;
use Carbon\Carbon;
use App\Models\Master_Subscription;
use App\Models\Subscription_product;
use App\Models\Master_product;
use App\Models\Wallet_Transaction;
use App\Models\Customer_Address;


class QueryController extends Controller
{

public function getPaidOrders()
{
    // Step 1: Get matching order IDs (from CTE `free_q`)
    $freeOrderIds = Master_order::where('created', '2024-07-16')
        ->where('status', 'paid')
        ->where('remark', 'not like', 'free%')
        ->pluck('id');

    // Step 2: Join all related tables using query builder
    $results = DB::table('order_product as a')
        ->join('master_order as mo', 'mo.id', '=', 'a.oid')
        ->join('master_product as p', 'a.pid', '=', 'p.id')
        ->join('master_booth as bt', 'mo.bid', '=', 'bt.id')
        ->select([
            'bt.region',
            'bt.id as booth_id',
            'bt.sapcode',
            'p.materialcode',
            'bt.name as sapname',
            'bt.address as booth',
            'p.category',
            'p.pname as product',
            DB::raw('SUM(a.quantity) as OrderQuantity'),
            'p.package',
            DB::raw("CASE WHEN p.id = 2 THEN 'PC' ELSE p.uom END as uom"),
            'a.price',
            DB::raw('SUM(a.quantity * a.price) as OrderValue'),
        ])
        ->whereIn('mo.id', $freeOrderIds)
        ->where('bt.region', 'Bhubaneswar') // or 'Chennai'
        ->groupBy('bt.id', 'p.id', 'bt.region', 'bt.sapcode', 'p.materialcode', 'bt.name', 'bt.address', 'p.category', 'p.pname', 'p.package', 'a.price', 'p.id', 'p.uom')
        ->get();

    return response()->json($results);
}
public function create(Request $request)
{
    $validated = $request->validate([
        'id'            => 'required|integer',
        'ccode'          => 'required|string|max:10',
        'ltamount'       => 'required|integer',
        'balance'        => 'required|numeric',
        'refby'          => 'required|string|max:20',
        'dnd_status'     => 'required|integer',
        'dnd_reason'     => 'required|string',
        'customer_type'  => 'required|integer',
        'name'          => 'required|string|max:100',
        'cno'         => 'required|string|max:15',
        'email'          => 'nullable|email|max:100',
    ]);
    $validated['doj'] = Carbon::now()->toDateString();
    $validated['toj'] = Carbon::now()->toTimeString();

    $customer = Master_Customer::create($validated);

    return response()->json([
        'message' => 'Customer created successfully',
        'data' => $customer
    ], 201);
}
public function create_address(Request $request)
{
    $validated = $request->validate([
        'id' => 'required|integer',
        'address' => 'required|string|max:255',
        'city' => 'required|string|max:100',
        'state' => 'required|string|max:100',
        'zip' => 'required|string|max:20',
        'country' => 'required|string|max:100',
    ]);

    // Assuming you have an Address model and it has a create method
    $address = Address::create($validated);

    return response()->json([
        'message' => 'Address created successfully',
        'data' => $address
    ], 201);    


}
public function createOrder()
{
    $tomorrow = now()->addDay()->toDateString();

    $subscriptions = Master_Subscription::where('status', 'Active')
        ->where('vacation_status', 0)
        ->where(function ($query) use ($tomorrow) {
            $query->whereNull('pausedate')
                  ->orWhereDate('pausedate', '!=', $tomorrow);
        })
        ->limit(50)
        ->get();

    
    $subscriptionIds = $subscriptions->pluck('id')->toArray();
    $cids=$subscriptions->pluck('cid')->unique();


    $products = Subscription_Product::whereIn('sid', $subscriptionIds)->get();

   $amount=0;
    $grouped = $products->groupBy('sid');

    
    $subscriptionsWithProducts = $subscriptions->map(function ($sub) use ($grouped) {
        $sub->products = $grouped->get($sub->id, collect())->values(); // safe fallback to empty array
        return $sub;
    });
foreach ($subscriptionsWithProducts as $subscription) {
    $latitude = Customer_Address::where('id', $subscription->adid)->value('latitude');
    $longitude = Customer_Address::where('id', $subscription->adid)->value('longitude');

    // Loop through each product linked to this subscription
    foreach ($subscription->products as $product) {
        $quantity = $product->quantity;
        $pid = $product->pid;

        $price = Master_Product::where('id', $pid)->value('price');
        $amount = $price * $quantity;

        Master_order::create([
            'cid'      => $subscription->cid,
            'rid'      => $subscription->rid,
            'adid'     => $subscription->adid,
            'latitude' => substr($latitude, 0, 10),
            'longitude'=> substr($longitude, 0, 10),
            'amount'   => $amount,
            'remark'   => 'Yes',
            'bid'      => $subscription->bid,
            'valid'    => '1',
            'status'   => 'Created',
            'created' => now(),
            'updated' => now(),
        ]);
    }
}
//STEP 1 DONE
// STEP 2: Create Wallet Transactions





$latestTxnIds = Wallet_Transaction::select('cid', DB::raw('MAX(id) as max_id'))
    ->whereIn('cid', $cids)
    ->groupBy('cid')
    ->pluck('max_id', 'cid');

$ledgers = Wallet_Transaction::whereIn('id', $latestTxnIds->values())
    ->pluck('ledger', 'cid');

$orders = Master_order::select('id', 'cid', 'amount')
    ->whereIn('cid', $cids)
    ->where('status', 'Created')
    ->get();

// Separate IDs for bulk updates
$paidOrderIds = [];
$cancelledOrderIds = [];

foreach ($orders as $order) {
    $ledger = $ledgers[$order->cid] ?? 0;
    if ($ledger >= $order->amount) {
        $paidOrderIds[] = $order->id;
    } else {
        $cancelledOrderIds[] = $order->id;
    }
}

// ✅ Bulk update "Paid"
if (!empty($paidOrderIds)) {
    Master_order::whereIn('id', $paidOrderIds)
        ->update(['status' => 'Paid']);
}

// ✅ Bulk update "Cancelled"
if (!empty($cancelledOrderIds)) {
    Master_order::whereIn('id', $cancelledOrderIds)
        ->update(['status' => 'Cancelled']);
}

    }


}
