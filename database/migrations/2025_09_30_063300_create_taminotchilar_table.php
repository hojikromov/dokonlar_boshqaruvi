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
        Schema::create('taminotchilar', function (Blueprint $table) {
            $table->id();
            $table->string('name', 70);
            $table->string('phone', 20)->nullable()->unique();
            $table->string('address', 70)->nullable();
            $table->decimal('debt', 15, 2)->default(0);
            $table->timestamps();
        });        
    }    
           
    /**
     * Reverse the migrations.
     */      
    public function down(): void
    {
        Schema::dropIfExists('taminotchilar');
    }
};
