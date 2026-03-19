<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RawController extends Controller
{
    public function createOrder()
    {
        DB::unprepared("
            -- STEP 1: Insert Orders for Active Subscriptions Delivering Tomorrow
            INSERT INTO master_order (
                cid, rid, adid, latitude, longitude, amount,
                remark, bid, valid, status, created, updated
            )
            SELECT 
                ms.cid,
                ms.rid,
                ms.adid,
                NULLIF(LEFT(ca.latitude, 10), ''),
                NULLIF(LEFT(ca.longitude, 10), ''),
                sp.quantity * mp.price AS amount,
                'Yes',
                ms.bid,
                1,
                'Created',
                NOW(),
                NOW()
            FROM master_subscription ms
            JOIN subscription_product sp ON ms.id = sp.sid
            JOIN master_product mp ON sp.pid = mp.id
            LEFT JOIN customer_address ca ON ms.adid = ca.id
WHERE ms.status = 'Active'
  AND ms.vacation_status = 0
  AND (
      ms.pausedate IS NULL 
      OR (ms.pausedate != '' AND DATE(ms.pausedate) != CURDATE() + INTERVAL 1 DAY)
  )

            LIMIT 50;

            -- STEP 2: Create temp table with latest wallet txn per cid
            DROP TEMPORARY TABLE IF EXISTS latest_txn;
            CREATE TEMPORARY TABLE latest_txn AS
            SELECT cid, MAX(id) AS max_id
            FROM wallet_transaction
            GROUP BY cid;

            -- STEP 3: Get latest ledger per cid
            DROP TEMPORARY TABLE IF EXISTS ledger_by_cid;
            CREATE TEMPORARY TABLE ledger_by_cid AS
            SELECT wt.cid, wt.ledger
            FROM wallet_transaction wt
            JOIN latest_txn lt ON wt.id = lt.max_id;

            -- STEP 4: Update orders to Paid where balance is sufficient
            UPDATE master_order mo
            JOIN ledger_by_cid l ON mo.cid = l.cid
            SET mo.status = 'Paid'
            WHERE mo.status = 'Created'
              AND l.ledger >= mo.amount;

            -- STEP 5: Update remaining eligible orders to Cancelled
            UPDATE master_order mo
            JOIN ledger_by_cid l ON mo.cid = l.cid
            SET mo.status = 'Cancelled'
            WHERE mo.status = 'Created'
              AND l.ledger < mo.amount;
        ");

        return response()->json(['message' => 'Orders created and status updated successfully.']);
    }
}
