<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'data_pegawai_asli';
    protected $primaryKey = 'id_pegawai';
    public $timestamps = false; 

    protected $fillable = [
        'nik','nama','tempat_lahir','tanggal_lahir','jenis_kelamin',
        'nip','id_bidang','id_sub_bidang','id_golongan','id_eselon',
        'id_eselon_uang_harian','id_eselon_penginapan',
        'id_eselon_biaya_tiket_pesawat_luar_negeri','id_representasi',
        'tingkat','pangkat_tmt','jabatan','posisi','posisi_2','ttd',
        'jabatan_tmt','masa_kerja_thn','masa_kerja_bln','latihan_jabatan_nama',
        'latihan_jabatan_tahun','pendidikan_nama','lulus','email',
        'email_verified_at','no_telp','lulus_tingkat','usia','no_rekening',
        'status','kategori_sppd','asistensi','status_verifikator','thumb',
        'password','remember_token','last_password_change','is_login',
        'role_pergeseran','role_bpjs','role_kkpd','role_tapd','cert_data'
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'cert_data'
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'email_verified_at' => 'datetime',
        'last_password_change' => 'datetime',
    ];

    // RELASI ----------------------------------------------------

    public function golongan()
    {
        return $this->belongsTo(Golongan::class, 'id_golongan', 'id_golongan');
    }

    public function bidang()
    {
        return $this->belongsTo(Bidang::class, 'id_bidang', 'id_bidang');
    }

    public function subBidang()
    {
        return $this->belongsTo(SubBidang::class, 'id_sub_bidang', 'id_sub_bidang');
    }
    public function level()
    {
        return $this->belongsTo(Level::class, 'id_level', 'id_level');
    }
}

