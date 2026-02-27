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
    Schema::create('quote_requests', function (Blueprint $table) {
        $table->id();
        $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
        $table->string('name');
        $table->string('email');
        $table->string('phone');
        $table->string('company')->nullable();
        $table->text('notes')->nullable();
        $table->enum('status', ['pending', 'processed', 'done'])->default('pending');
        $table->boolean('is_read')->default(false);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quote_requests');
    }
};
