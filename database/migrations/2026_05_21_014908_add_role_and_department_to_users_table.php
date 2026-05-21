<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['user', 'dept_admin', 'system_admin'])->default('user')->after('email');
            $table->foreignId('department_id')->nullable()->after('role')
                  ->constrained('departments', 'department_id')
                  ->onDelete('set null');
            $table->boolean('is_approved')->default(false)->after('department_id');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
            $table->dropColumn(['role', 'department_id', 'is_approved']);
        });
    }
};
