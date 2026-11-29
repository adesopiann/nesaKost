<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('branch_images')) {
            return;
        }

        Schema::create('branch_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_dorm_id')->constrained('branch_dorm')->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('image_path', 255);
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
            $table->index(['branch_dorm_id', 'is_primary']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('branch_images');
    }
};
