
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 餐廳基本資料
        Schema::create('restaurants', function (Blueprint $table) {
            $table->comment('餐廳資料');
            $table->id()->comment('ID');
            $table->string('name', 150)->comment('名稱');
            $table->text('description')->nullable()->comment('介紹');
            $table->string('phone', 30)->comment('聯絡電話');
            $table->string('email')->nullable()->comment('Email');
            $table->string('address')->comment('地址');
            $table->string('status', 20)->default('pending')->comment('狀態：pending待審核、active營業中、suspended停用');
            $table->integer('created_id')->nullable()->comment('建立者');
            $table->integer('updated_id')->nullable()->comment('修改者');
            $table->integer('deleted_id')->nullable()->comment('刪除者');
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('status');
        });

        // 餐廳管理員與帳號對應
        Schema::create('restaurant_users', function (Blueprint $table) {
            $table->comment('餐廳管理員與使用者關聯表');
            $table->id()->comment('關聯ID');
            $table->unsignedBigInteger('restaurant_id')->comment('餐廳ID，對應restaurants.id');
            $table->unsignedBigInteger('user_id')->comment('使用者ID，對應users.id');
            $table->string('role', 30)->default('staff')->comment('管理角色：owner擁有者、manager管理員、staff員工');
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['restaurant_id', 'user_id']);
            $table->index('user_id');
        });

        // 每週固定營業時間
        Schema::create('restaurant_business_hours', function (Blueprint $table) {
            $table->comment('餐廳每週固定營業時間表');
            $table->id()->comment('營業時間ID');
            $table->unsignedBigInteger('restaurant_id')->comment('餐廳ID');
            $table->unsignedTinyInteger('day_of_week')->comment('星期：1週一至7週日');
            $table->time('open_time')->comment('開始營業時間');
            $table->time('close_time')->comment('結束營業時間');
            $table->integer('created_id')->nullable()->comment('建立者');
            $table->integer('updated_id')->nullable()->comment('修改者');
            $table->integer('deleted_id')->nullable()->comment('刪除者');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['restaurant_id', 'day_of_week']);
        });

        // 特殊日期營業時間
        Schema::create('restaurant_special_hours', function (Blueprint $table) {
            $table->comment('餐廳特殊營業日與公休日資料表');
            $table->id()->comment('特殊營業日ID');
            $table->unsignedBigInteger('restaurant_id')->comment('餐廳ID');
            $table->date('date')->comment('特殊營業日期');
            $table->boolean('is_closed')->default(false)->comment('是否整日公休：0否、1是');
            $table->time('open_time')->nullable()->comment('特殊開始營業時間');
            $table->time('close_time')->nullable()->comment('特殊結束營業時間');
            $table->string('note')->nullable()->comment('特殊營業日備註');
            $table->integer('created_id')->nullable()->comment('建立者');
            $table->integer('updated_id')->nullable()->comment('修改者');
            $table->integer('deleted_id')->nullable()->comment('刪除者');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['restaurant_id', 'date']);
        });

        // 餐桌資料
        Schema::create('restaurant_tables', function (Blueprint $table) {
            $table->comment('餐廳餐桌資料表');
            $table->id()->comment('餐桌ID');
            $table->unsignedBigInteger('restaurant_id')->comment('餐廳ID');
            $table->string('table_number', 30)->comment('餐桌編號');
            $table->unsignedInteger('min_capacity')->default(1)->comment('餐桌最少建議容納人數');
            $table->unsignedInteger('capacity')->comment('餐桌最大容納人數');
            $table->string('status', 20)->default('active')->comment('餐桌狀態：active啟用、inactive停用');
            $table->integer('created_id')->nullable()->comment('建立者');
            $table->integer('updated_id')->nullable()->comment('修改者');
            $table->integer('deleted_id')->nullable()->comment('刪除者');
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['restaurant_id', 'table_number']);
            $table->index(['restaurant_id', 'status', 'capacity'], 'idx_table_availability');
        });

        // 餐廳預約規則
        Schema::create('reservation_rules', function (Blueprint $table) {
            $table->comment('餐廳預約限制與營運規則表');
            $table->id()->comment('規則ID');
            $table->unsignedBigInteger('restaurant_id')->comment('餐廳ID');
            $table->unsignedInteger('duration_minutes')->default(90)->comment('每次用餐時間，單位分鐘');
            $table->unsignedInteger('slot_interval_minutes')->default(30)->comment('可預約時段間隔，單位分鐘');
            $table->unsignedInteger('min_guests')->default(1)->comment('每筆預約最少人數');
            $table->unsignedInteger('max_guests')->default(8)->comment('每筆預約最多人數');
            $table->unsignedInteger('advance_days')->default(30)->comment('最多可提前預約天數');
            $table->unsignedInteger('min_advance_minutes')->default(60)->comment('最晚需提前幾分鐘訂位');
            $table->unsignedInteger('cancellation_hours')->default(2)->comment('取消訂位需提前小時數');
            $table->boolean('auto_confirm')->default(true)->comment('是否自動確認預約：0否、1是');
            $table->integer('created_id')->nullable()->comment('建立者');
            $table->integer('updated_id')->nullable()->comment('修改者');
            $table->integer('deleted_id')->nullable()->comment('刪除者');
            $table->timestamps();
            $table->softDeletes();

            $table->unique('restaurant_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservation_rules');
        Schema::dropIfExists('restaurant_tables');
        Schema::dropIfExists('restaurant_special_hours');
        Schema::dropIfExists('restaurant_business_hours');
        Schema::dropIfExists('restaurant_users');
        Schema::dropIfExists('restaurants');
    }
};
