<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pledges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->decimal('monthly_amount', 10, 2);
            $table->enum('status', ['active', 'paused', 'cancelled'])->default('active');
            $table->date('next_due_date');
            $table->date('last_reminder_sent')->nullable();
            $table->integer('reminder_count')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pledges');
    }
};