<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (! Schema::hasColumn('products', 'model')) {
                $table->string('model')->nullable()->after('name');
            }
            if (! Schema::hasColumn('products', 'brochure')) {
                $table->string('brochure')->nullable()->after('main_image');
            }
        });

        if (! Schema::hasTable('product_videos')) {
            Schema::create('product_videos', function (Blueprint $table) {
                $table->id();
                $table->foreignId('product_id')->constrained()->cascadeOnDelete();
                $table->string('youtube_url', 500);
                $table->string('youtube_id', 64)->nullable();
                $table->string('title')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('product_videos');

        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'brochure')) {
                $table->dropColumn('brochure');
            }
            if (Schema::hasColumn('products', 'model')) {
                $table->dropColumn('model');
            }
        });
    }
};
