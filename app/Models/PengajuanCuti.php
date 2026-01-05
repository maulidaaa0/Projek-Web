<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengajuanCuti extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_cuti';

    protected $primaryKey = 'ID_PENGAJUAN';

    public $incrementing = false;

    protected $keyType = 'int';

    public $timestamps = false;

    protected $fillable = [
        'ID_PENGAJUAN',
        'ID_PEGAWAI',
        'ID_JENIS_CUTI',
        'ID_MANAJER',
        'TANGGAL_PENGAJUAN',
        'TANGGAL_MULAI',
        'TANGGAL_SELESAI',
        'STATUS',
    ];

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'ID_PEGAWAI', 'ID_PEGAWAI');
    }

    public function jenisCuti(): BelongsTo
    {
        return $this->belongsTo(JenisCuti::class, 'ID_JENIS_CUTI', 'ID_JENIS_CUTI');
    }

    public function manajer(): BelongsTo
    {
        return $this->belongsTo(Manajer::class, 'ID_MANAJER', 'ID_MANAJER');
    }
}
