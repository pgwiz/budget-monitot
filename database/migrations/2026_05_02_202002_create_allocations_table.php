<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('budget_cycle_id')->constrained('budget_cycles');
            $table->foreignId('from_sector_id')->nullable()->constrained('sectors')->nullOnDelete();
            $table->foreignId('to_sector_id')->constrained('sectors');
            $table->foreignId('allocated_by')->constrained('users');
            $table->decimal('amount', 18, 2)->unsigned();
            $table->text('comment')->nullable();
            $table->string('status')->default('pending');
            $table->timestamp('allocated_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('allocations');
    }
};
