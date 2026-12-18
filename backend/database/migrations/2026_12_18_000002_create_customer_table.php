
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 顧客資料
        Schema::create('customers', function (Blueprint $table) {
            $table->comment('顧客基本資料與會員帳號對應表');
            $table->id()->comment('顧客ID');
            $table->unsignedBigInteger('user_id')->nullable()->comment('會員帳號ID，對應users.id，訪客可為NULL');
            $table->string('name', 150)->comment('顧客姓名');
            $table->string('phone', 30)->comment('顧客聯絡電話');
            $table->string('email')->nullable()->comment('顧客Email');
            $table->timestamps();
            $table->softDeletes();
            
            $table->unique('user_id');
            $table->index('phone');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
