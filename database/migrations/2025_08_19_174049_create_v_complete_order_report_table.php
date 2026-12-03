<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("DROP VIEW IF EXISTS v_completed_order_report");

        DB::statement("CREATE VIEW v_completed_order_report AS
            SELECT o.id,o.created_at AS date,o.customer_name,o.customer_phone_no,u.email,mo.option_value AS colour,oe.delivery_address AS address,oe.delivery_state AS state,oe.delivery_postcode AS postcode,pm.name AS payment_mode,p.payment_reference
            FROM orders o
            JOIN order_bike_details ob ON o.id=ob.order_id
            JOIN order_extensions oe ON o.id=oe.order_id
            JOIN payments p ON o.id=p.order_id
            JOIN payment_modes pm ON p.payment_mode_id=pm.id
            JOIN users u ON o.customer_id=u.id
            LEFT JOIN master_options mo ON ob.colour=mo.id
            WHERE o.deleted_at IS NULL  AND o.cancelled_at IS NULL AND o.status <> -1 AND p.status <>-1
            ORDER BY o.created_at;
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('v_completed_order_report');
    }
};
