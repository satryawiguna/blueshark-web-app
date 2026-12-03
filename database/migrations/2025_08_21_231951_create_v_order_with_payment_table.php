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
        DB::statement("DROP VIEW IF EXISTS v_order_with_payment");

        DB::statement("CREATE VIEW v_order_with_payment AS
            SELECT 
                o.id,
                o.order_number,
                o.customer_id,
                o.customer_name,
                o.customer_phone_no,
                o.total_w_tax,
                COALESCE(SUM(p.amount), 0) AS paid_amount,
                CASE 
                    WHEN COALESCE(SUM(p.amount), 0) = 0 THEN 'Not Paid'
                    WHEN COALESCE(SUM(p.amount), 0) < o.total_w_tax THEN 'Partially Paid'
                    WHEN COALESCE(SUM(p.amount), 0) = o.total_w_tax THEN 'Fully Paid'
                    WHEN COALESCE(SUM(p.amount), 0) > o.total_w_tax THEN 'Over Paid'
                END AS payment_status,
                o.status AS order_status,   
                o.created_at
            FROM orders o
            LEFT JOIN payments p 
                ON o.id = p.order_id 
            AND p.status <> -1
            WHERE o.deleted_at IS NULL
            GROUP BY o.id, o.order_number, o.customer_id, o.customer_name, o.customer_phone_no, o.total_w_tax, o.status, o.created_at;
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS v_order_with_payment");
    }
};
