<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Otpkontrakasrama extends Model
{
    protected $table = 'otp_kontrak_asrama';

    protected $fillable = [
        'no_pengajuan',
        'nomor_wa',
        'kode_otp',
        'expired_at',
        'verified_at',
    ];
}
