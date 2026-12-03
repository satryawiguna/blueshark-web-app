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
        DB::statement("DROP VIEW IF EXISTS v_promotion_tracking_report");

        DB::statement("CREATE VIEW v_promotion_tracking_report AS
                SELECT 
                    DATE(p.created_at) AS date,
                    COUNT(*) AS total_registration,
                    COALESCE(SUM(o.total_wo_tax),0) AS total_wo_tax,
                    COALESCE(SUM(ob.quantity),0) AS total_bikes_quantity,
                    COUNT(CASE WHEN channel_source = 'MyMesra website' THEN 1 END) AS mymesra_website,
                    COUNT(CASE WHEN channel_source = 'Setel app' THEN 1 END) AS setel_app
                FROM promo_solo p
                LEFT JOIN orders o ON o.id=p.order_id
                LEFT JOIN order_bike_details ob ON o.id=ob.order_id
                WHERE o.deleted_at IS NULL AND p.deleted_at IS NULL
                GROUP BY DATE(p.created_at)
                ORDER BY DATE(p.created_at);
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('v_promotion_tracking_report');
    }
};
