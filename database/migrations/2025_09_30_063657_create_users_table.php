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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('full_name', 50);
            $table->string('username', 50)->unique();
            $table->string('password');
            $table->enum('role', ['super_admin', 'admin', 'cashier']);
            $table->decimal('oylik_maosh', 12, 2);
            $table->foreignId('branch_id')->nullable()->constrained('filiallar');
            $table->timestamps();
        });
    }    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
