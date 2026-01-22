<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('users', function (Blueprint $table) {
        // Add user_type only if it doesn't exist
        if (!Schema::hasColumn('users', 'user_type')) {
            $table->enum('user_type', ['user', 'vendor', 'admin'])->default('user')->after('email');
        }

        // Add status only if it doesn't exist
        if (!Schema::hasColumn('users', 'status')) {
            $table->string('status')->default('active')->after('user_type');
        }
    });
}


   public function down()
{
    Schema::table('users', function (Blueprint $table) {
        if (Schema::hasColumn('users', 'user_type')) {
            $table->dropColumn('user_type');
        }
        if (Schema::hasColumn('users', 'status')) {
            $table->dropColumn('status');
        }
    });
}

};
