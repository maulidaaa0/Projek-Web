<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pegawai extends Model
{
    use HasFactory;

    protected $table = 'pegawai';

    protected $primaryKey = 'ID_PEGAWAI';

    public $incrementing = false;

    protected $keyType = 'int';

    public $timestamps = false;

    protected $fillable = [
        'ID_PEGAWAI',
        'NAMA',
        'EMAIL',
        'TANGGAL_LAHIR',
    ];

    public function pengajuanCutis(): HasMany
    {
        return $this->hasMany(PengajuanCuti::class, 'ID_PEGAWAI', 'ID_PEGAWAI');
    }
}
