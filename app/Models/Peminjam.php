<?php

namespace App\Models;  

use Illuminate\Database\Eloquent\Model;  

class Peminjam extends Model
{

    // Field yang boleh diisi secara mass-assignment (pakai create atau update)
    protected $fillable = [
        'nama',   // nama peminjam
        'umur',   // umur peminjam
        'email'   // email peminjam
    ];
}
