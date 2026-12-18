
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // AI 客服對話 Session
        Schema::create('ai_conversations', function (Blueprint $table) {
            $table->comment('AI客服對話Session資料表');
            $table->id()->comment('對話ID');
            $table->uuid('uuid')->comment('對外使用的對話UUID');
            $table->unsignedBigInteger('restaurant_id')->comment('對話所屬餐廳ID');
            $table->unsignedBigInteger('customer_id')->nullable()->comment('顧客ID，訪客可為NULL');
            $table->char('guest_token_hash', 64)->nullable()->comment('訪客對話存取Token的雜湊值，不存明文');
            $table->unsignedBigInteger('reservation_id')->nullable()->comment('對話所關聯的預約ID，可為NULL');
            $table->string('title')->nullable()->comment('對話標題');
            $table->string('status', 20)->default('active')->comment('對話狀態：active進行中、closed結束、handoff人工接手');
            $table->string('channel', 20)->default('web')->comment('對話來源：web網站、line、app');
            $table->timestamp('last_message_at')->nullable()->comment('最後一則訊息時間');
            $table->timestamp('expires_at')->nullable()->comment('訪客對話存取權限到期時間');
            $table->timestamps();

            $table->unique('uuid');
            $table->index(['restaurant_id', 'status']);
            $table->index(['customer_id', 'created_at']);
            $table->index('reservation_id');
            $table->index('guest_token_hash');
        });

        // AI 客服訊息紀錄
        Schema::create('ai_messages', function (Blueprint $table) {
            $table->comment('AI客服對話訊息與Tool Calling執行紀錄表');
            $table->id()->comment('訊息ID');
            $table->unsignedBigInteger('conversation_id')->comment('對話ID，對應ai_conversations.id');
            $table->string('role', 20)->comment('訊息角色：user顧客、assistant AI、tool工具、system系統');
            $table->longText('content')->nullable()->comment('訊息文字內容，可為NULL');
            $table->string('model', 100)->nullable()->comment('使用的LLM模型名稱');
            $table->string('tool_name', 100)->nullable()->comment('呼叫的工具名稱，例如check_availability');
            $table->string('tool_call_id', 150)->nullable()->comment('Tool Calling識別碼');
            $table->json('metadata')->nullable()->comment('Tool參數、工具結果及其他擴充資訊，應遮罩敏感資料');
            $table->string('status', 20)->nullable()->comment('執行狀態：success成功、error失敗');
            $table->timestamps();

            $table->index(
                ['conversation_id', 'id'],
                'idx_conversation_messages'
            );
            $table->index('tool_call_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_messages');
        Schema::dropIfExists('ai_conversations');
    }
};
