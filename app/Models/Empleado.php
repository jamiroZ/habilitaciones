<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
    protected $fillable = ['nombre', 'dni', 'puesto', 'activo'];

    public function documentos()
    {
        return $this->morphMany(Documento::class, 'documentable');
    }
}