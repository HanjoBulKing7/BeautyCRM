<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dias_inhabiles', function (Blueprint $table) {
            $table->id();
            $table->date('fecha')->unique();
            $table->string('motivo', 150);
            $table->timestamps();
        });

        // Días de descanso obligatorio 2027 (calendario oficial de México)
        $dias = [
            ['2027-01-01', 'Año Nuevo'],
            ['2027-02-01', 'Día de la Constitución'],
            ['2027-03-15', 'Natalicio de Benito Juárez'],
            ['2027-05-01', 'Día del Trabajo'],
            ['2027-06-06', 'Jornada electoral'],
            ['2027-09-16', 'Día de la Independencia'],
            ['2027-11-15', 'Día de la Revolución'],
            ['2027-12-25', 'Navidad'],
        ];
        $now = now();
        DB::table('dias_inhabiles')->insert(array_map(
            fn ($d) => ['fecha' => $d[0], 'motivo' => $d[1], 'created_at' => $now, 'updated_at' => $now],
            $dias
        ));
    }

    public function down(): void
    {
        Schema::dropIfExists('dias_inhabiles');
    }
};
