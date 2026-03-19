<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\Master_order;

class Test_Job implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        //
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
        Log::info($results);

    }
}
