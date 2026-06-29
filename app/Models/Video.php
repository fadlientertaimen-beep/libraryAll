<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Video extends Model
{
    use HasFactory;
    protected $table = 'videos';
    protected $primaryKey = 'idVideo';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['idVideo', 'namaVideo', 'namaKreator', 'deskripsi', 'fileVideo', 'rating', 'jumlahViewer'];
}
