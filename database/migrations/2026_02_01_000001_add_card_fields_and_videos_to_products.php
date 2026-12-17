<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (! Schema::hasColumn('products', 'description_point_1')) {
                $table->string('description_point_1', 200)->nullable()->after('short_description');
            }
            if (! Schema::hasColumn('products', 'description_point_2')) {
                $table->string('description_point_2', 200)->nullable()->after('description_point_1');
            }
            if (! Schema::hasColumn('products', 'description_point_3')) {
                $table->string('description_point_3', 200)->nullable()->after('description_point_2');
            }
            if (! Schema::hasColumn('products', 'stock_quantity')) {
                $table->unsignedInteger('stock_quantity')->default(10)->after('price');
            }
        });

        if (! Schema::hasTable('product_videos')) {
            Schema::create('product_videos', function (Blueprint $table) {
                $table->id();
                $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
                $table->string('video_path');
                $table->string('title')->nullable();
                $table->integer('sort_order')->default(0)->index();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('product_videos');

        Schema::table('products', function (Blueprint $table) {
            $columns = array_filter([
                Schema::hasColumn('products', 'description_point_1') ? 'description_point_1' : null,
                Schema::hasColumn('products', 'description_point_2') ? 'description_point_2' : null,
                Schema::hasColumn('products', 'description_point_3') ? 'description_point_3' : null,
                Schema::hasColumn('products', 'stock_quantity') ? 'stock_quantity' : null,
            ]);

            if (! empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
