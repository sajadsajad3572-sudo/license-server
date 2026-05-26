<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('licenses', function (Blueprint $table) {

            $table->id();

            $table->string('license_key')->unique();

            $table->boolean('status')->default(true);

            $table->timestamp('expired_at')->nullable();

            $table->string('hwid')->nullable();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('licenses');
    }
};
