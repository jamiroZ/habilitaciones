<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoDocumento extends Model
{
    protected $fillable = ['nombre', 'aplica_a', 'obligatorio'];

    public function documentos()
    {
        return $this->hasMany(Documento::class);
    }
}