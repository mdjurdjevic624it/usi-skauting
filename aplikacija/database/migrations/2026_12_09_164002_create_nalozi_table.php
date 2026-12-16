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
        Schema::create('nalozi', function (Blueprint $table) {
            $table->id();
            $table->string('tip', 20);
            $table->date('rok');
            $table->string('stanje', 20);
            $table->foreignId('igrac_id')->constrained('igraci');
            $table->foreignId('skaut_id')->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nalozi');
    }
};
