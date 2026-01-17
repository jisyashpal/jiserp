<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('employee_code')->nullable()->unique()->after('id');
            $table->foreignId('department_id')->nullable()->after('password')->constrained()->nullOnDelete();
            $table->foreignId('designation_id')->nullable()->after('department_id')->constrained()->nullOnDelete();
            $table->foreignId('shift_id')->nullable()->after('designation_id')->constrained()->nullOnDelete();

            // Basic Info
            $table->date('joining_date')->nullable()->after('shift_id');
            $table->date('separation_date')->nullable()->after('joining_date');
            $table->date('date_of_birth')->nullable()->after('separation_date');
            $table->enum('gender', ['male', 'female', 'other'])->nullable()->after('date_of_birth');
            $table->enum('blood_group', ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'])->nullable()->after('gender');
            $table->enum('marital_status', ['single', 'married', 'divorced', 'widowed'])->nullable()->after('blood_group');

            // Contact Info
            $table->string('phone')->nullable()->after('marital_status');
            $table->string('emergency_contact')->nullable()->after('phone');
            $table->string('emergency_contact_name')->nullable()->after('emergency_contact');
            $table->string('emergency_contact_relation')->nullable()->after('emergency_contact_name');

            // Address
            $table->text('address')->nullable()->after('emergency_contact_relation');
            $table->text('current_address')->nullable()->after('address');
            $table->text('permanent_address')->nullable()->after('current_address');

            // Professional Info
            $table->string('qualification')->nullable()->after('permanent_address');
            $table->integer('experience_years')->nullable()->after('qualification');
            $table->string('previous_company')->nullable()->after('experience_years');

            // Financial Info
            $table->string('bank_account_no')->nullable()->after('previous_company');
            $table->string('bank_name')->nullable()->after('bank_account_no');
            $table->string('bank_ifsc')->nullable()->after('bank_name');
            $table->string('pan_card')->nullable()->after('bank_ifsc');
            $table->string('aadhar_card')->nullable()->after('pan_card');

            // Profile
            $table->string('profile_photo')->nullable()->after('aadhar_card');

            // Status
            $table->boolean('is_active')->default(true)->after('profile_photo');
            $table->softDeletes();
        });
    }
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropColumn(['employee_code', 'department_id', 'designation_id', 'shift_id', 'joining_date', 'separation_date', 'date_of_birth', 'gender', 'blood_group', 'marital_status', 'phone', 'emergency_contact', 'emergency_contact_name', 'emergency_contact_relation', 'address', 'current_address', 'permanent_address', 'qualification', 'experience_years', 'previous_company', 'bank_account_no', 'bank_name', 'bank_ifsc', 'pan_card', 'aadhar_card', 'profile_photo', 'is_active']);
        });
    }
};
