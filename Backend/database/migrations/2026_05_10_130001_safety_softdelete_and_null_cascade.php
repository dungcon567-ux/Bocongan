<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Posts: thêm soft delete + đổi cascade thành nullOnDelete
        Schema::table('posts', function (Blueprint $table) {
            // Drop foreign cũ (cascadeOnDelete)
            $table->dropForeign(['category_id']);
            // Cho phép null
            $table->unsignedBigInteger('category_id')->nullable()->change();
            // Re-add với nullOnDelete
            $table->foreign('category_id')->references('id')->on('categories')->nullOnDelete();
            // Soft delete
            if (! Schema::hasColumn('posts', 'deleted_at')) {
                $table->softDeletes();
            }
        });

        // Categories: thêm soft delete để có thể restore
        Schema::table('categories', function (Blueprint $table) {
            if (! Schema::hasColumn('categories', 'deleted_at')) {
                $table->softDeletes();
            }
        });

        // Documents: cho phép NULL field, đảm bảo issued_date nullable (đã nullable rồi nhưng để chắc)
        // Crime reports: thêm soft delete để admin lỡ tay
        Schema::table('crime_reports', function (Blueprint $table) {
            if (! Schema::hasColumn('crime_reports', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->unsignedBigInteger('category_id')->nullable(false)->change();
            $table->foreign('category_id')->references('id')->on('categories')->cascadeOnDelete();
            $table->dropSoftDeletes();
        });
        Schema::table('categories', function (Blueprint $table) { $table->dropSoftDeletes(); });
        Schema::table('crime_reports', function (Blueprint $table) { $table->dropSoftDeletes(); });
    }
};
