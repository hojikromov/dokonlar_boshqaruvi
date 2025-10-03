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
        Schema::create('sotuv_detallar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained('sotuvlar')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('tovarlar');
            $table->integer('quantity');
            $table->decimal('unit_price', 15, 2);
            $table->decimal('total_amount', 15, 2);
            $table->timestamps();
        }); 
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sotuv_detallar');
    }
};
