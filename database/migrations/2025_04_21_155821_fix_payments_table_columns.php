<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Check if payments table exists first
        if (Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table) {

                // Fix transaction_id typo safely
                if (Schema::hasColumn('payments', 'transction_id')) {
                    $table->renameColumn('transction_id', 'transaction_id');
                }

                // Modify amount column
                $table->decimal('amount', 10, 2)
                      ->nullable()
                      ->change();

                // Add missing payment_method column
                if (!Schema::hasColumn('payments', 'payment_method')) {
                    $table->string('payment_method')
                          ->after('status')
                          ->default('credit_card');
                }

                // Add foreign key constraint safely
                if (Schema::hasTable('users')) {
                    $table->foreignId('teacher_id')
                          ->after('student_id')
                          ->constrained('users')
                          ->onDelete('cascade');
                }
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table) {
                // Reverse transaction_id rename
                $table->renameColumn('transaction_id', 'transction_id');

                // Reverse amount column
                $table->integer('amount')->change();

                // Remove payment_method
                $table->dropColumn('payment_method');

                // Drop foreign key
                $table->dropForeign(['teacher_id']);
                $table->dropColumn('teacher_id');
            });
        }
    }
};
