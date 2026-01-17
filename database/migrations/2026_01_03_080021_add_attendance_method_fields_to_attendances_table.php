<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->enum('method', ['manual', 'biometric'])->default('manual')->after('user_id');
            $table->string('device_id')->nullable()->after('method');
            $table->string('wifi_ip', 45)->nullable()->after('clock_out_location');
        });
    }
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn(['method', 'device_id', 'wifi_ip']);
        });
    }
};
