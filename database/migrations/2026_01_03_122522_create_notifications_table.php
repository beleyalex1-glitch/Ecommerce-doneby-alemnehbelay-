<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable'); // Can be user, admin, vendor
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            
            // Add foreign key constraints if needed
            $table->index(['notifiable_type', 'notifiable_id']);
            $table->index('read_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('notifications');
    }
};