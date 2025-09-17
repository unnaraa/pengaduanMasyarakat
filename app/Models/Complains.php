<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complains extends Model
{
    use HasFactory;

    protected $table = 'complaints';

    protected $fillable = [
        'user_id',
        'category_id',
        'no_aduan',
        'judul',
        'keterangan',
        'image',
        'lokasi_aduan',
        'tanggal_aduan',
        'status'
    ]; 

    public function kategori(){
        // ManyToOne itu sama kaya belongsTo jadi bisa buat banyak
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }
    public function pengadu(){
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}