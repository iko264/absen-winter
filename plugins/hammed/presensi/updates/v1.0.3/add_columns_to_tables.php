<?php

use Winter\Storm\Database\Schema\Blueprint;
use Winter\Storm\Database\Updates\Migration;
use Winter\Storm\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('hammed_presensi_employees', function (Blueprint $table) {
            $table->string('nip', 50)->unique()->after('id');
            $table->string('nama')->after('nip');
            $table->string('jabatan')->after('nama');
            $table->string('email')->unique()->after('jabatan');
            $table->unsignedInteger('user_id')->nullable()->unique()->after('email');
        });

        Schema::table('hammed_presensi_attendances', function (Blueprint $table) {
            $table->unsignedInteger('employee_id')->after('id');
            $table->date('date')->after('employee_id');
            $table->time('check_in')->nullable()->after('date');
            $table->time('check_out')->nullable()->after('check_in');

            $table->unique(['employee_id', 'date']);
        });
    }

    public function down()
    {
        Schema::table('hammed_presensi_attendances', function (Blueprint $table) {
            $table->dropUnique(['employee_id', 'date']);
        });

        Schema::table('hammed_presensi_attendances', function (Blueprint $table) {
            $table->dropColumn(['employee_id', 'date', 'check_in', 'check_out']);
        });

        Schema::table('hammed_presensi_employees', function (Blueprint $table) {
            $table->dropUnique(['nip']);
            $table->dropUnique(['email']);
            $table->dropUnique(['user_id']);
        });

        Schema::table('hammed_presensi_employees', function (Blueprint $table) {
            $table->dropColumn(['nip', 'nama', 'jabatan', 'email', 'user_id']);
        });
    }
};
