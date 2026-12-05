<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Reserva;
use App\Models\MovimientoStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservaController extends Controller
{
    public function index()
    {
        // Liberar automáticamente bloqueos temporales mayores a 10 minutos (HU-01)
        $expiradas = Reserva::where('estado', 'bloqueada')
            ->where('expira_en', '<', now())
            ->get();

        foreach ($expiradas as $exp) {
            $producto = Producto::find($exp->producto_id);
            if ($producto) {
                $producto->stock_actual += $exp->cantidad;
                $producto->save();
            }
            $exp->estado = 'cancelada';
            $exp->save();
        }

        $productos = Producto::where('stock_actual', '>', 0)->orderBy('nombre')->get();
        $reservas = Reserva::with('producto')->latest()->get();

        return view('reservas.index', compact('productos', 'reservas'));
    }

    // Bloqueo temporal por 10 minutos (HU-01)
    public function store(Request $request)
    {
        $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'cliente_evento' => 'required|string|max:120',
            'fecha_evento' => 'required|date',
            'cantidad' => 'required|integer|min:1',
        ]);

        $producto = Producto::findOrFail($request->producto_id);

        if ($producto->stock_actual < $request->cantidad) {
            return back()->withErrors(['stock' => 'No hay stock suficiente disponible para bloquear esa cantidad.']);
        }

        // Retener stock por 10 minutos
        $producto->stock_actual -= $request->cantidad;
        $producto->save();

        Reserva::create([
            'producto_id' => $producto->id,
            'user_id' => Auth::id(),
            'cliente_evento' => $request->cliente_evento,
            'fecha_evento' => $request->fecha_evento,
            'cantidad' => $request->cantidad,
            'estado' => 'bloqueada',
            'expira_en' => now()->addMinutes(10),
        ]);

        return back()->with('success', 'Recurso bloqueado temporalmente por 10 minutos.');
    }

    // Confirmar reserva (HU-10)
    public function confirmar($id)
    {
        $reserva = Reserva::findOrFail($id);

        if ($reserva->estado !== 'bloqueada' || $reserva->expira_en < now()) {
            return back()->withErrors(['reserva' => 'La reserva ya expiró o no está disponible para confirmar.']);
        }

        $reserva->estado = 'confirmada';
        $reserva->expira_en = null;
        $reserva->save();

        MovimientoStock::create([
            'producto_id' => $reserva->producto_id,
            'user_id' => Auth::id(),
            'tipo' => 'salida',
            'cantidad' => $reserva->cantidad,
            'motivo' => 'Reserva confirmada: ' . $reserva->cliente_evento,
        ]);

        return back()->with('success', 'Reserva confirmada definitivamente.');
    }

    // Cancelar reserva y devolver stock (HU-10)
    public function cancelar($id)
    {
        $reserva = Reserva::findOrFail($id);

        if ($reserva->estado === 'cancelada') {
            return back();
        }

        $producto = Producto::find($reserva->producto_id);
        if ($producto) {
            $producto->stock_actual += $reserva->cantidad;
            $producto->save();
        }

        $reserva->estado = 'cancelada';
        $reserva->expira_en = null;
        $reserva->save();

        return back()->with('success', 'Reserva cancelada y stock reintegrado al catálogo.');
    }
}
