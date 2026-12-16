<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Izvestaj extends Model
{
    use HasFactory;

    public const PREPORUKE = ['pratiti dalje', 'uži izbor', 'odustati'];

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'izvestaji';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'nalog_id',
        'stanje',
        'protivnik',
        'datum_utakmice',
        'takmicenje',
        'utisak',
        'snimak',
        'tehnika',
        'taktika',
        'fizika',
        'karakter',
        'prednosti',
        'mane',
        'preporuka',
        'datum_predaje',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'nalog_id' => 'integer',
            'datum_utakmice' => 'date',
            'tehnika' => 'integer',
            'taktika' => 'integer',
            'fizika' => 'integer',
            'karakter' => 'integer',
            'datum_predaje' => 'datetime',
        ];
    }

    public function nalog(): BelongsTo
    {
        return $this->belongsTo(Nalog::class);
    }
}
