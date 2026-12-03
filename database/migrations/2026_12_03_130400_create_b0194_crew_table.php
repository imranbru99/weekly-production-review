<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0194_crew', function (Blueprint $table) {
            $table->id();
            $table->string('role_title');
            $table->string('shift_name');
            $table->string('station_name');
            $table->boolean('overtime_ok')->default(false);
            $table->string('badge_code');
            $table->string('emergency_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0194_crew');
    }
};
