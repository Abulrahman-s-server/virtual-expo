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
        $this->setRoles(['school', 'admin', 'teacher']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $this->setRoles(['school', 'admin']);
    }

    private function setRoles(array $roles): void
    {
        Schema::table('users', function (Blueprint $table) use ($roles) {
            $table->enum('role', $roles)->default('school')->change();
        });
    }
};
