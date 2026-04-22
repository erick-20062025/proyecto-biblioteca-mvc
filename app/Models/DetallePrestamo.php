<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetallePrestamo extends Model
{
    use HasFactory;

    protected $table = 'detalle_prestamo';
    protected $fillable = ['id_prestamo', 'id_libro'];

    // Relación: Un detalle pertenece a un préstamo
    public function prestamo()
    {
        return $this->belongsTo(Prestamo::class, 'id_prestamo');
    }

    // Relación: Un detalle pertenece a un libro
    public function libro()
    {
        return $this->belongsTo(Libro::class, 'id_libro');
    }
}