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
        Schema::create('igraci', function (Blueprint $table) {
            $table->id();
            $table->string('ime', 80);
            $table->string('prezime', 80);
            $table->string('pozicija', 20);
            $table->date('datum_rodjenja');
            $table->string('status', 40);
            $table->string('razlog_statusa')->nullable();
            $table->date('datum_statusa')->nullable();
            $table->foreignId('klub_id')->constrained('klubovi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('igraci');
    }
};
