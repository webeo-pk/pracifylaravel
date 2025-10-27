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
        Schema::table('payments', function (Blueprint $table) {
            // Make columns nullable first if they might contain null values
            $table->foreignId('course_id')->nullable()->change();
            $table->foreignId('student_id')->nullable()->change();

            // Add missing teacher_id if it doesn't exist
            if (!Schema::hasColumn('payments', 'teacher_id')) {
                $table->foreignId('teacher_id')->constrained('users');
            }

            // Modify other columns as needed
            $table->decimal('admin_commission', 8, 2)->default(0)->change();
            $table->decimal('teacher_earning', 8, 2)->default(0)->change();
            $table->string('stripe_payment_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            //
        });
    }
};
