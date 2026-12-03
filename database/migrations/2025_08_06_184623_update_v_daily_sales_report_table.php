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
        DB::statement("DROP VIEW IF EXISTS v_daily_sales_report");

        DB::statement("CREATE VIEW v_daily_sales_report AS
                SELECT 
                    DATE(o.created_at) AS date,
                    COALESCE(SUM(o.total_wo_tax),0) AS total_wo_tax,
                    COALESCE(SUM(o.total_tax),0) AS total_tax,
                    COALESCE(SUM(o.total_w_tax),0) AS total_w_tax,
                    COALESCE(SUM(ob.total_wo_tax),0) AS total_bike_sales_wo_tax,
                    COALESCE(SUM(ob.quantity),0) AS total_bikes_quantity,
                    COALESCE(SUM(oa.total_wo_tax),0) AS total_accessories_sales_wo_tax
                FROM orders o
                LEFT JOIN order_bike_details ob ON o.id=ob.order_id
                LEFT JOIN order_accecories_details oa ON o.id=oa.order_id
                LEFT JOIN promo_solo p ON o.id=p.order_id
                WHERE o.deleted_at IS NULL  AND o.cancelled_at IS NULL AND o.status <> -1  AND p.deleted_at IS NULL
                GROUP BY DATE(o.created_at);
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS v_daily_sales_report");
    }
};
