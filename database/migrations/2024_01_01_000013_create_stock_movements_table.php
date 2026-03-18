<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('restrict');
            $table->foreignId('created_by')->constrained('users')->onDelete('restrict');
            $table->enum('type', ['purchase', 'sale', 'adjustment', 'return', 'damage', 'opening']);
            $table->enum('direction', ['in', 'out']);
            $table->decimal('quantity', 10, 3);
            $table->integer('before_quantity');
            $table->integer('after_quantity');
            $table->decimal('unit_price', 12, 2)->nullable();
            $table->string('reference_type')->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index('product_id');
            $table->index(['reference_type', 'reference_id']);
            $table->index('type');
            $table->index('created_at');
        });
    }
    public function down(): void { Schema::dropIfExists('stock_movements'); }
};
