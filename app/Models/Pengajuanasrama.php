<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengajuanasrama extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_asrama';

    protected $primaryKey = 'id';

    protected $fillable = [
        'no_pengajuan',
        'pembayaran_id',
        'angkatan',
        'pendaftaran_dari',
        'tanggal_lahir',
        'nim',
        'nama_bill_to',
        'nomor_pendaftaran',
        'nama',
        'email',
        'no_ktp',
        'alamat',
        'provinsi',
        'kabupaten',
        'kode_pos',
        'jenis_kelamin',
        'agama',
        'prodi',
        'no_hp',
        'nama_orangtua1',
        'hubungan_orangtua1',
        'no_hp_orangtua1',
        'alamat_orangtua1',
        'nama_orangtua2',
        'hubungan_orangtua2',
        'no_hp_orangtua2',
        'alamat_orangtua2',
        'tipe_asrama',
        'kebutuhan_khusus',
        'metode_persetujuan',
        'foto_ktp',
        'foto_selfi',
        'jangka_pembayaran',
        'pembayaran_bulan',
        'biaya_sewa_per_bulan',
        'total_sewa',
        'total_tarif',
        'kode_unik',
        'total_pembayaran',
        'bank_id',
        'nama_bank',
        'nomor_rekening',
        'nama_pemilik',
        'tanggal_pembayaran',
        'bukti_pembayaran',
        'tanggal_persetujuan_kontrak_asrama',
        'persetujuan_kontrak_asrama',
        'status_pengajuan',
    ];

    public function prov()
    {
        return $this->belongsTo(
            Provinsi::class,
            'provinsi',
            'id'
        );
    }

    public function kab()
    {
        return $this->belongsTo(
            Kabupaten::class,
            'kabupaten',
            'id'
        );
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'id', 'pembayaran_id');
    }

    public function tarif()
    {
        return $this->hasMany(
            Pengajuantarifasrama::class,
            'no_pengajuan',
            'no_pengajuan'
        );
    }
}
