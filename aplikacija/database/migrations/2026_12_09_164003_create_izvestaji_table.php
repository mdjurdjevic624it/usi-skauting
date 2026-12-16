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
        Schema::create('izvestaji', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nalog_id')->unique()->constrained('nalozi');
            $table->string('stanje', 20);
            $table->string('protivnik', 120)->nullable();
            $table->date('datum_utakmice')->nullable();
            $table->string('takmicenje', 120)->nullable();
            $table->text('utisak')->nullable();
            $table->string('snimak')->nullable();
            $table->unsignedInteger('tehnika')->nullable();
            $table->unsignedInteger('taktika')->nullable();
            $table->unsignedInteger('fizika')->nullable();
            $table->unsignedInteger('karakter')->nullable();
            $table->text('prednosti')->nullable();
            $table->text('mane')->nullable();
            $table->string('preporuka', 40)->nullable();
            $table->dateTime('datum_predaje')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('izvestaji');
    }
};
