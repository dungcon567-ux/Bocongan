<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crime_reports', function (Blueprint $table) {
            $table->id();
            $table->string('case_no', 50)->unique();         // Tự sinh BCA-yyyymmdd-xxxx
            $table->string('category')->default('khac');     // lua-dao | trom-cuop | ma-tuy | giao-thong | toi-pham-mang | khac
            $table->string('subject');                       // Tiêu đề tố giác
            $table->text('content');                         // Nội dung chi tiết
            $table->string('location')->nullable();          // Địa điểm xảy ra
            $table->dateTime('happened_at')->nullable();     // Thời gian xảy ra
            $table->string('reporter_name')->nullable();
            $table->string('reporter_phone', 30)->nullable();
            $table->string('reporter_email')->nullable();
            $table->string('reporter_address')->nullable();
            $table->boolean('anonymous')->default(false);
            $table->json('attachments')->nullable();         // Mảng URL tệp đính kèm
            $table->string('status', 30)->default('moi');    // moi | dang_xu_ly | da_xu_ly | huy
            $table->text('admin_note')->nullable();
            $table->ipAddress('ip')->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crime_reports');
    }
};
