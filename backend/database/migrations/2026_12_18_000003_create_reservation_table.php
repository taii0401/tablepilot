
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 預約主要資料
        Schema::create('reservations', function (Blueprint $table) {
            $table->comment('顧客餐廳預約主要資料表');
            $table->id()->comment('預約ID');
            $table->uuid('uuid')->comment('對外使用的預約UUID');
            $table->unsignedBigInteger('restaurant_id')->comment('餐廳ID，對應restaurants.id');
            $table->unsignedBigInteger('customer_id')->nullable()->comment('顧客ID，對應customers.id');
            $table->string('customer_name', 150)->comment('預約當下的顧客姓名');
            $table->string('customer_phone', 30)->comment('預約當下的顧客電話');
            $table->string('customer_email')->nullable()->comment('預約當下的顧客Email');
            $table->unsignedInteger('guest_count')->comment('預約用餐人數');
            $table->dateTime('start_at')->comment('預約開始時間');
            $table->dateTime('end_at')->comment('預約結束時間');
            $table->string('status', 30)->default('pending')->comment('預約狀態：pending待確認、confirmed已確認、cancelled已取消、completed完成、no_show未到');
            $table->string('source', 20)->default('web')->comment('預約來源：web網站、ai客服、admin後台');
            $table->text('note')->nullable()->comment('顧客預約備註');
            $table->timestamp('cancelled_at')->nullable()->comment('預約取消時間');
            $table->timestamps();
            $table->softDeletes();

            $table->unique('uuid');
            $table->index(
                ['restaurant_id', 'start_at', 'status'],
                'idx_restaurant_reservations'
            );
            $table->index(['customer_id', 'start_at']);
            $table->index(['restaurant_id', 'end_at']);
        });

        // 預約與餐桌的對應關係
        Schema::create('reservation_tables', function (Blueprint $table) {
            $table->comment('預約與實際分配餐桌關聯表');
            $table->id()->comment('關聯ID');
            $table->unsignedBigInteger('reservation_id')->comment('預約ID，對應reservations.id');
            $table->unsignedBigInteger('table_id')->comment('餐桌ID，對應restaurant_tables.id');
            $table->timestamps();
            $table->softDeletes();

            $table->unique(
                ['reservation_id', 'table_id'],
                'uq_reservation_table'
            );
            $table->index('table_id');
        });

        // 防止相同建立預約請求重複執行
        Schema::create('idempotency_keys', function (Blueprint $table) {
            $table->comment('API冪等性請求紀錄表，防止重複建立預約');
            $table->id()->comment('紀錄ID');
            $table->string('scope', 150)->comment('冪等性範圍，依餐廳、操作及呼叫者身分區分');
            $table->string('idempotency_key', 150)->comment('Client提供的唯一請求Key');
            $table->char('request_hash', 64)->comment('標準化請求內容的SHA-256雜湊');
            $table->unsignedBigInteger('reservation_id')->nullable()->comment('建立成功後對應的預約ID');
            $table->string('status', 20)->default('processing')->comment('處理狀態：processing處理中、completed已完成');
            $table->timestamp('expires_at')->comment('冪等性紀錄到期時間');
            $table->timestamps();

            $table->unique(
                ['scope', 'idempotency_key'],
                'uq_idempotency_scope_key'
            );
            $table->index('reservation_id');
            $table->index('expires_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('idempotency_keys');
        Schema::dropIfExists('reservation_tables');
        Schema::dropIfExists('reservations');
    }
};
