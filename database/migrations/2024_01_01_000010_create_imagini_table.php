<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('imagini', function (Blueprint $table) {
            $table->id();
            $table->string('imagine'); // relative path in storage/app/public/imagini
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('imagini');
    }
};
