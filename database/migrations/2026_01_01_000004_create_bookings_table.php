<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 40)->unique();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->string('product_name');
            $table->decimal('product_price', 12, 2)->nullable();
            $table->string('customer_name');
            $table->string('phone', 30)->index();
            $table->string('email');
            $table->date('booking_date')->nullable();
            $table->unsignedInteger('quantity')->default(1);
            $table->text('message')->nullable();
            $table->string('status', 30)->default('Pending')->index();
            $table->text('admin_notes')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
