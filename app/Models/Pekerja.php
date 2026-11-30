<?php

namespace App\Models;

use App\JenisKelamin;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pekerja extends Model
{
    use HasFactory;

    protected $table = 'pekerja';

    //enumerator preload
    protected $casts = [
        'kelamin' => JenisKelamin::class,
    ];

    protected $fillable = [
        'nama','id_pekerja','nik','no_kk','email','telp','foto', 'dokumen' ,'alamat','desa','kecamatan','kota','provinsi',

        'rekening','nama_rek','rt','rw','tempat_lahir','tgl_lahir','tgl_bergabung','tgl_resign','kpj', 'naker',

        'kelamin','status_kawin','pendidikan','status_aktif', 'is_self_registered', 'anak',

        'nama_emergency','telp_emergency','hubungan_emergency','ibu_kandung',

        'created_by'
    ];

    protected $hidden = [
        'foto',
    ];

    public function getImageBase64Attribute()
    {
        // Check if the 'foto' column has data
        if ($this->foto) {
            // Convert binary data to a Base64 string that HTML can read
            return 'data:image/jpeg;base64,' . base64_encode($this->foto);
        }

        // Return null if no photo exists
        return null;
    }

    public function absensi()
    {
        return $this->belongsTo(Absensi::class, 'id_pic', 'id');
    }

    function absensiPekerja(){
        return $this->hasMany(Absensi::class, 'id_pekerja');
    }

    public function absensiMany()
    {
        return $this->hasMany(Absensi::class, 'id_pekerja', 'id');
    }

    public function pkwt()
    {
        return $this->hasMany(PKWT::class, 'id_pekerja');
    }

    // 🔥 PKWT yang AKTIF (hanya 1 seharusnya)
    public function pkwtAktif()
    {
        return $this->hasOne(PKWT::class, 'id_pekerja')
            ->where('status_aktif', 1);
    }

    // 🔥 PKWT yang PENDING APPROVAL (status_aktif = 2)
    public function pkwtPending()
    {
        return $this->hasOne(PKWT::class, 'id_pekerja')
            ->where('status_aktif', 2)
            ->latestOfMany();
    }

    // 🔥 PKWT paling akhir
    public function latestPkwt()
    {
        return $this->hasOne(PKWT::class, 'id_pekerja')
            ->latestOfMany();
    }

    public function absensiByUnitTanggal($unitId, $date)
    {
        return $this->hasOne(Absensi::class, 'id_pekerja')
            ->where('id_unit', $unitId)
            ->whereDate('tgl_absensi', $date);
    }

    public function penilaianPkwt()
    {
        return $this->hasMany(Penilaian_Pkwt::class, 'id_pekerja');
    }

    public function tunjangan()
    {
        return $this->hasMany(Tunjangan::class, 'id_pekerja', 'id');
    }

    public function potongan()
    {
        return $this->hasMany(Potongan::class, 'id_pekerja', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
}
