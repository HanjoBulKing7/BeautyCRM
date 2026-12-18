<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Días en que el salón no abre: no se puede agendar ni en línea ni desde el admin. */
class DiaInhabil extends Model
{
    protected $table = 'dias_inhabiles';
    protected $fillable = ['fecha', 'motivo'];
    protected $casts = ['fecha' => 'date'];

    /** Motivo si la fecha (Y-m-d) está cerrada, o null si se puede agendar. */
    public static function motivo(string $ymd): ?string
    {
        return static::whereDate('fecha', $ymd)->value('motivo');
    }

    /** @return array<string,string> fecha Y-m-d => motivo, entre dos fechas. */
    public static function entre(string $desde, string $hasta): array
    {
        return static::whereBetween('fecha', [$desde, $hasta])->get(['fecha', 'motivo'])
            ->mapWithKeys(fn ($d) => [$d->fecha->toDateString() => $d->motivo])->all();
    }
}
