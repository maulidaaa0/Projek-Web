<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Departemen extends Model
{
    use HasFactory;

    protected $table = 'departemen';

    protected $primaryKey = 'ID_DEPARTEMEN';

    public $incrementing = false;

    protected $keyType = 'int';

    public $timestamps = false;

    protected $fillable = [
        'ID_DEPARTEMEN',
        'NAMA_DEPARTEMEN',
        'LOKASI',
    ];

    public function manajer(): BelongsTo
    {
        return $this->belongsTo(Manajer::class, 'ID_MANAJER', 'ID_MANAJER');
    }
}
