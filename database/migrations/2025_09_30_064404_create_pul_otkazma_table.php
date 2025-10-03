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
        Schema::create('pul_otkazma', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['branch_to_main', 'main_to_supplier']);
            $table->foreignId('branch_id')->nullable()->constrained('filiallar');
            $table->foreignId('supplier_id')->nullable()->constrained('taminotchilar');
            $table->decimal('amount', 15, 2);
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }        

    /**    
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pul_otkazma');
    }
};
