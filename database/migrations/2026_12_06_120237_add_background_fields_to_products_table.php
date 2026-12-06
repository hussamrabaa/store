<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('image_original')->nullable();
            $table->boolean('background_removed')->default(false);
            $table->string('background_type', 20)->default('default');
            $table->string('background_color', 7)->nullable();
            $table->string('background_image')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'image_original',
                'background_removed',
                'background_type',
                'background_color',
                'background_image',
            ]);
        });
    }
};
