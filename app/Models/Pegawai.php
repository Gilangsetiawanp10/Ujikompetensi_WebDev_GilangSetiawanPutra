<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    use HasFactory;

    protected $table = 'pegawai';
    protected $primaryKey = 'id_pegawai'; 
    public $timestamps = true;

    protected $fillable = [
        'nip',
        'nama',
        'alamat',
        'telp',
        'jenis_kelamin',
        'jabatan',
        'tgl_lahir',
    ];
}