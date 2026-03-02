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
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
            $table->string('password_hash')->nullable()->after('phone');
            $table->integer('role_id')->nullable()->after('password_hash');
            $table->integer('profile_id')->nullable()->after('role_id');
            $table->integer('plant_id')->nullable()->after('profile_id');
            $table->integer('company_id')->nullable()->after('plant_id');
            $table->string('department')->nullable()->after('company_id');
            $table->boolean('is_active')->default(true)->after('department');
            $table->datetime('last_login')->nullable()->after('is_active');
            $table->string('status')->default('active')->after('last_login');
            $table->integer('created_by')->nullable()->after('status');
            $table->integer('updated_by')->nullable()->after('created_by');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone', 'password_hash', 'role_id', 'profile_id',
                'plant_id', 'company_id', 'department', 'is_active',
                'last_login', 'status', 'created_by', 'updated_by'
            ]);
        });
    }

};
