<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up()
{
    DB::statement('
        ALTER TABLE payments
        CHANGE transction_id transaction_id VARCHAR(255),
        MODIFY amount DECIMAL(10,2),
        ADD payment_method VARCHAR(255) AFTER status,
        ADD teacher_id BIGINT UNSIGNED AFTER student_id
    ');

    Schema::table('payments', function (Blueprint $table) {
        $table->foreign('teacher_id')->references('id')->on('users');
    });
}

public function down()
{
    DB::statement('
        ALTER TABLE payments
        CHANGE transaction_id transction_id VARCHAR(255),
        MODIFY amount INTEGER,
        DROP payment_method,
        DROP teacher_id
    ');
}
};
