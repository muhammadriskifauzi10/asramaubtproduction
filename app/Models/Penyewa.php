<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penyewa extends Model
{
    use HasFactory;

    protected $table = 'penyewa';
    protected $primaryKey = 'id';

    protected $fillable = [

        // ==========================================
        // FIELD LAMA
        // ==========================================
        'jenis_penyewa',
        'angkatan',
        'namalengkap',
        'noktp',
        'nohp',
        'nim',
        'kip',
        'email',
        'jenis_kelamin',
        'alamat',
        'nama_bill_to',

        'status_asrama',
        'status_catering',
        'status',
        'operator_id',

        // ==========================================
        // FIELD BARU
        // ==========================================

        // Data Pendaftaran
        'nomor_pendaftaran_simaba',

        // Data Alamat dan Akademik
        'provinsi',
        'kabupaten',
        'kode_pos',
        'agama',
        'prodi',

        // Data Orang Tua 1
        'namaorangtua1',
        'hubunganorangtua1',
        'nohporangtua1',
        'alamatorangtua1',

        // Data Orang Tua 2
        'namaorangtua2',
        'hubunganorangtua2',
        'nohporangtua2',
        'alamatorangtua2',

        // Persetujuan dan Dokumen
        'metodepersetujuan',
        'fotoktp',
        'fotoselfie',
    ];

    public function user()
    {
        return $this->hasOne(User::class, 'id', 'operator_id');
    }
}
