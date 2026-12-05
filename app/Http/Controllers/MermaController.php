<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\MermaDevolucion;
use App\Models\MovimientoStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MermaController extends Controller
{
    public function index(Request $request)
    {
        $productos = Producto::orderBy('nombre')->get();
        
        // Alertas de stock mínimo (HU-04)
        $alertas = Producto::whereColumn('stock_actual', '<=', 'stock_minimo')->get();

        // Consulta filtrada por rango de fechas (HU-03)
        $query = MermaDevolucion::with('producto')->orderBy('fecha_registro', 'desc');
        if ($request->filled('desde')) {
            $query->whereDate('fecha_registro', '>=', $request->desde);
        }
        if ($request->filled('hasta')) {
            $query->whereDate('fecha_registro', '<=', $request->hasta);
        }
        $registros = $query->get();

        return view('mermas.index', compact('productos', 'alertas', 'registros'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'tipo' => 'required|in:merma,devolucion',
            'cantidad' => 'required|integer|min:1',
            'motivo' => 'required|string|max:150',
            'fecha_registro' => 'required|date',
        ]);

        $producto = Producto::findOrFail($request->producto_id);

        if ($request->tipo === 'merma' && $producto->stock_actual < $request->cantidad) {
            return back()->withErrors(['stock' => 'La merma supera el stock actual disponible.']);
        }

        // Merma descuenta inventario; devolución en buen estado lo reingresa (HU-11)
        if ($request->tipo === 'merma') {
            $producto->stock_actual -= $request->cantidad;
            $tipoMov = 'salida';
        } else {
            $producto->stock_actual += $request->cantidad;
            $tipoMov = 'entrada';
        }
        $producto->save();

        MermaDevolucion::create([
            'producto_id' => $producto->id,
            'user_id' => Auth::id(),
            'tipo' => $request->tipo,
            'cantidad' => $request->cantidad,
            'motivo' => $request->motivo,
            'fecha_registro' => $request->fecha_registro,
        ]);

        MovimientoStock::create([
            'producto_id' => $producto->id,
            'user_id' => Auth::id(),
            'tipo' => $tipoMov,
            'cantidad' => $request->cantidad,
            'motivo' => strtoupper($request->tipo) . ': ' . $request->motivo,
        ]);

        return back()->with('success', 'Registro aplicado y stock actualizado.');
    }
}
