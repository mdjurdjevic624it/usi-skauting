<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Nalog extends Model
{
    use HasFactory;

    public const TIPOVI = ['teren', 'video'];

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'nalozi';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'tip',
        'rok',
        'stanje',
        'igrac_id',
        'skaut_id',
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
            'rok' => 'date',
            'igrac_id' => 'integer',
            'skaut_id' => 'integer',
        ];
    }

    public function igrac(): BelongsTo
    {
        return $this->belongsTo(Igrac::class);
    }

    public function skaut(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function izvestaj(): HasOne
    {
        return $this->hasOne(Izvestaj::class);
    }
}
