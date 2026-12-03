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
                COALESCE(COUNT(ps.id),0) AS total_registration,
                COALESCE(COUNT(CASE WHEN ps.has_upload_marii_cas=1 THEN 1 ELSE 0 END),0) AS total_uploaded,
                COALESCE(COUNT(CASE WHEN ps.marii_cas_approved=-1 THEN 1 ELSE 0 END),0) AS total_rejected,
                COALESCE(COUNT(CASE WHEN p.status=1 THEN 1 ELSE 0 END),0) AS total_paid,
                COALESCE(COUNT(CASE WHEN ps.status=1 THEN 1 ELSE 0 END),0) AS total_finished
            FROM orders o
            JOIN promo_solo ps ON o.id=ps.order_id
            LEFT JOIN payments p ON o.id=p.order_id
            WHERE o.deleted_at IS NULL  AND o.cancelled_at IS NULL AND o.status <> -1  AND ps.deleted_at IS NULL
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
