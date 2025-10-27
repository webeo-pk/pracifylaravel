<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            // Common fields
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('phone');
            $table->enum('gender', ['male', 'female', 'other']);
            $table->enum('role', ['student', 'teacher', 'admin', 'organization']);
            $table->string('password');
            $table->string('nic_number')->nullable()->unique();

            // Teacher-specific fields
            $table->enum('qualification', ['bachelor', 'master', 'phd'])->nullable();
            $table->text('address')->nullable();
            $table->string('nic_front')->nullable(); // For NIC front image
            $table->string('nic_back')->nullable(); // For NIC back image

            // Organization-specific fields
            $table->string('company_name')->nullable();
            $table->string('website')->nullable();
            $table->enum('representative_role', ['ceo', 'hr', 'employee'])->nullable();
            $table->string('cnic_front')->nullable(); // For CNIC front image
            $table->string('cnic_back')->nullable(); // For CNIC back image

            // Authentication
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
