<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Only administrators set new passwords now, so the requests are no longer
     * used. Pending rows still held a recoverable copy of the chosen password.
     */
    public function up(): void
    {
        Schema::dropIfExists('password_reset_requests');
    }

    /**
     * Restores the empty table. The deleted requests cannot be recovered.
     */
    public function down(): void
    {
        Schema::create('password_reset_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('school_id')->nullable()->constrained()->nullOnDelete();
            $table->string('email');
            $table->text('requested_password')->nullable();
            $table->string('status')->default('pending');
            $table->timestamp('resolved_at')->nullable();
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }
};
