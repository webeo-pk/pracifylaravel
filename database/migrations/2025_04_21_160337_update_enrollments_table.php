<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('enrollments', function (Blueprint $table) {
            // Add teacher_id if missing
            if (!Schema::hasColumn('enrollments', 'teacher_id')) {
                $table->foreignId('teacher_id')->constrained('users');
            }

            // Ensure payment_status exists
            if (!Schema::hasColumn('enrollments', 'payment_status')) {
                $table->string('payment_status')->default('pending');
            }
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            //
        });
    }
};
