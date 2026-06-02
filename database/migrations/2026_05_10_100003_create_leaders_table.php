<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leaders', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('rank');
            $table->string('position');
            $table->string('avatar')->nullable();
            $table->year('year_of_birth')->nullable();
            $table->string('hometown')->nullable();
            $table->string('ethnicity')->default('Kinh');
            $table->text('biography')->nullable();
            $table->text('party_position')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leaders');
    }
};
