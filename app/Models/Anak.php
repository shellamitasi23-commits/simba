<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anak extends Model
{
    use HasFactory;
    protected $table = 'anak';
    protected $guarded = ['id'];

    public function warga()
    {
        return $this->belongsTo(Warga::class);
    }

    public function ibu()
    {
        return $this->belongsTo(Warga::class, 'warga_id');
    }
    public function kms()
    {
        // Sesuaikan 'anak_id' dengan nama kolom foreign key di tabel kms_anaks
        return $this->hasMany(KmsAnak::class, 'anak_id');
    }
}
