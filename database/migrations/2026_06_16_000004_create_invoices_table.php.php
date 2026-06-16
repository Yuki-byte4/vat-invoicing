<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('series', 10)->default('INV');
            $table->unsignedInteger('counter');
            $table->date('date');
            $table->foreignId('buyer_id')->constrained()->onDelete('cascade');
            $table->string('issued_by');
            $table->string('received_by')->nullable();
            $table->enum('vat_mode', ['per_line', 'total'])->default('total');
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->decimal('vat_amount', 10, 2)->default(0);
            $table->decimal('total', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};