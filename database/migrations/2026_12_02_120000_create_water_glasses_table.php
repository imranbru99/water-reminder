<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('water_glasses', function (Blueprint $table) {
            $table->id();
            $table->date('for_date')->nullable();
            $table->unsignedInteger('glasses')->default(0);
            $table->unsignedInteger('last_hour')->default(0);
            $table->unsignedInteger('target')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('water_glasses');
    }
};
