<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class item extends Model
{
    use HasFactory;
     protected $fillable = ['nama_karyawan', 'umur_karyawan','alamat_karyawan', 'telp_karyawan'];
}
