<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['producto_id', 'user_id', 'cliente_evento', 'fecha_evento', 'cantidad', 'estado', 'expira_en'])]
class Reserva extends Model
{
    protected function casts(): array
    {
        return [
            'expira_en' => 'datetime',
        ];
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }
}
