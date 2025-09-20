<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Presence extends Model
{
    use HasFactory;
    protected $fillable = [
    'nama_kegiatan',
    'tgl', // <--- Ubah ini menjadi 'tgl'
    'waktu_mulai',
];
}