<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    use HasFactory;

    // Especificar el nombre de la tabla
    protected $table = 'usuarios';

    protected $fillable = ['nombre', 'correo', 'telefono'];

    /**
     * Relación: Un usuario tiene muchos pedidos
     */
    public function pedidos()
    {
        return $this->hasMany(Pedido::class, 'id_usuario');
    }
}