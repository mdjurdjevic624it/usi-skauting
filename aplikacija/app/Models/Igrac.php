<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Igrac extends Model
{
    use HasFactory;

    public const POZICIJE = ['golman', 'bek', 'vezni', 'krilo', 'napad'];

    public const STATUSI_ZA_NALOG = ['evidentiran', 'u praćenju', 'potencijalni cilj'];

    public const PRELAZI = [
        'u praćenju' => ['potencijalni cilj', 'odbijen'],
        'potencijalni cilj' => ['pregovori', 'u praćenju', 'odbijen'],
        'pregovori' => ['potpisan', 'odbijen', 'potencijalni cilj'],
    ];

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'igraci';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'ime',
        'prezime',
        'pozicija',
        'datum_rodjenja',
        'status',
        'razlog_statusa',
        'datum_statusa',
        'klub_id',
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
            'datum_rodjenja' => 'date',
            'datum_statusa' => 'date',
            'klub_id' => 'integer',
        ];
    }

    public function klub(): BelongsTo
    {
        return $this->belongsTo(Klub::class);
    }

    public function nalozi(): HasMany
    {
        return $this->hasMany(Nalog::class);
    }

    public function izvestaji(): HasManyThrough
    {
        return $this->hasManyThrough(Izvestaj::class, Nalog::class, 'igrac_id', 'nalog_id');
    }

    public function imaPodnetIzvestaj(): bool
    {
        return $this->izvestaji()->where('izvestaji.stanje', 'podnet')->exists();
    }

    public function dozvoljeniPrelazi(): array
    {
        return self::PRELAZI[$this->status] ?? [];
    }
}
