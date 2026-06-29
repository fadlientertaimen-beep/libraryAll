<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Buku extends Model
{
    use HasFactory;
    protected $table = 'buku';
    protected $primaryKey = 'idBuku';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['idBuku', 'NamaBuku', 'NamaPengarang', 'qty', 'Kategori', 'Cover'];
}
