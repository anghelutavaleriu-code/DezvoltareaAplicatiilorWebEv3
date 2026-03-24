<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produse', function (Blueprint $table) {
            $table->id();
            $table->string('nume');
            $table->decimal('pret', 10, 2);
            $table->foreignId('imagine_id')->nullable()->constrained('imagini')->nullOnDelete();
            $table->unsignedInteger('cantitate')->default(0);
            $table->string('producator');
            $table->unsignedTinyInteger('nota')->default(1); // 1-5
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produse');
    }
};
