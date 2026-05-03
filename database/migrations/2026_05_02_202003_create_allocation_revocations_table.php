<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('allocation_revocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('allocation_id')->constrained('allocations');
            $table->foreignId('revoked_by')->constrained('users');
            $table->text('reason');
            $table->timestamp('revoked_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('allocation_revocations');
    }
};
