<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('number')->index();          // Số hiệu, vd: 02/2025/NĐ-CP
            $table->string('type', 80);                 // Nghị định, Thông tư, Quyết định, Công văn, ...
            $table->string('title');
            $table->text('summary')->nullable();
            $table->string('issuer')->nullable();        // Cơ quan ban hành
            $table->date('issued_date')->nullable();
            $table->date('effective_date')->nullable();
            $table->string('status', 30)->default('hieu_luc'); // hieu_luc | het_hieu_luc | du_thao
            $table->string('field')->nullable();         // Lĩnh vực
            $table->string('file_url')->nullable();      // PDF link
            $table->unsignedBigInteger('downloads')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->timestamps();

            $table->index(['type', 'issued_date']);
            $table->index(['status', 'issued_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
