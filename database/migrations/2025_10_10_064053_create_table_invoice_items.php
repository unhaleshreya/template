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
        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('invoice_id');
            $table->unsignedBigInteger('proinvoice_id')->nullable();
            $table->string('product_name');
            $table->integer('quantity')->default(1);
            $table->decimal('rate')->default(0);
            $table->decimal('total')->default(0);
            $table->unsignedBigInteger('admin_id');
            $table->unsignedBigInteger('hsn_code_id')->nullable();
            $table->string('type')->nullable(); // e.g. product / service
            $table->decimal('discount')->default(0);
            $table->decimal('tax')->default(0);
            $table->decimal('cgst')->nullable();
            $table->decimal('sgst')->nullable();
            $table->decimal('igst')->nullable();
            $table->timestamps();

            // Foreign Keys
            $table->foreign('invoice_id')->references('id')->on('invoices')->onDelete('cascade');
            $table->foreign('admin_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_items');
    }
};
