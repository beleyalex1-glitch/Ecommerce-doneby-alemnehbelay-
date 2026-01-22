<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Create table using raw SQL
        DB::statement("CREATE TABLE IF NOT EXISTS `notifications` (
            `id` char(36) NOT NULL,
            `type` varchar(255) NOT NULL,
            `notifiable_type` varchar(255) NOT NULL,
            `notifiable_id` bigint UNSIGNED NOT NULL,
            `data` text NOT NULL,
            `read_at` timestamp NULL DEFAULT NULL,
            `created_at` timestamp NULL DEFAULT NULL,
            `updated_at` timestamp NULL DEFAULT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        // Add indexes
        DB::statement("ALTER TABLE `notifications`
            ADD PRIMARY KEY (`id`),
            ADD KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)");
    }

    public function down()
    {
        Schema::dropIfExists('notifications');
    }
};