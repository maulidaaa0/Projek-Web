<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisCuti extends Model
{
    use HasFactory;

    protected $table = 'jenis_cuti';

    protected $primaryKey = 'ID_JENIS_CUTI';

    public $incrementing = false;

    protected $keyType = 'int';

    public $timestamps = false;

    protected $fillable = [
        'ID_JENIS_CUTI',
        'NAMA_JENIS',
        'JUMLAH_HARI_MAKSIMAL',
        'DESKRIPSI',
    ];

    public function pengajuanCutis(): HasMany
    {
        return $this->hasMany(PengajuanCuti::class, 'ID_JENIS_CUTI', 'ID_JENIS_CUTI');
    }
}
