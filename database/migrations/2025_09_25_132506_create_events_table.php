<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->datetime('dateandtime')->nullable();
            $table->unsignedBigInteger('category')->nullable();
            $table->string('odds')->nullable();
            $table->string('tip')->nullable();
            $table->unsignedBigInteger('tipster_id')->nullable();
            $table->string('team_A')->nullable();
            $table->string('team_B')->nullable();
            $table->string('tip_type')->nullable();
            $table->string('country_code')->nullable();
            $table->string('country_name')->nullable();
            $table->tinyInteger('status')->default(0);
            $table->tinyInteger('payment_status')->default(0);
            $table->tinyInteger('is_approve')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
