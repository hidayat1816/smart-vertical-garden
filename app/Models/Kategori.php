<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = "kategori";

    protected $fillable = [
        'nama_kategori',
        'deskripsi',
        'dokumentasi'
    ];

    public function photoPath($request)
    {
        if ($request->hasFile('dokumentasi')) {
            $path = $request->file('dokumentasi')->store('dokumentasi_kategori', 'public');
            return $path;
        }
        return null;
    }
}
