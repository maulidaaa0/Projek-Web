<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Manajer extends Model
{
    use HasFactory;

    protected $table = 'manajer';

    protected $primaryKey = 'ID_MANAJER';

    public $incrementing = false;

    protected $keyType = 'int';

    public $timestamps = false;

    protected $fillable = [
        'ID_MANAJER',
        'NAMA',
        'JABATAN',
        'EMAIL',
    ];

    public function departemens(): HasMany
    {
        return $this->hasMany(Departemen::class, 'ID_MANAJER', 'ID_MANAJER');
    }

    public function pengajuanCutis(): HasMany
    {
        return $this->hasMany(PengajuanCuti::class, 'ID_MANAJER', 'ID_MANAJER');
    }
}
