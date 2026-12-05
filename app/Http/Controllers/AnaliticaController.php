<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Reserva;
use Illuminate\Http\Request;

class AnaliticaController extends Controller
{
    public function index(Request $request)
    {
        $invitados = $request->input('invitados', 80);
        $tipoEvento = $request->input('tipo_evento', 'boda');

        // Factor multiplicador según complejidad del evento
        $factorEvento = match ($tipoEvento) {
            'boda' => 1.15,
            'corporativo' => 0.90,
            default => 1.00,
        };

        $productos = Producto::all();
        $sugerencias = [];

        foreach ($productos as $p) {
            // Historial real de reservas confirmadas de este producto
            $promedioHistorico = Reserva::where('producto_id', $p->id)
                ->where('estado', 'confirmada')
                ->avg('cantidad');

            // Cálculo base por ratio de invitados según categoría
            $estimadoBase = match ($p->categoria) {
                'Mobiliario' => str_contains(strtolower($p->nombre), 'silla')
                    ? ceil($invitados * 1.05)
                    : (str_contains(strtolower($p->nombre), 'mesa') ? ceil($invitados / 8) : ceil($invitados / 40)),
                'Decoración' => str_contains(strtolower($p->nombre), 'centro')
                    ? ceil($invitados / 8)
                    : 1,
                'Iluminación' => ceil($invitados / 15),
                default => ceil($invitados / 20),
            };

            // Combinación ponderada entre heurística por aforo e historial real (IA Experimental)
            $cantidadSugerida = $promedioHistorico
                ? ceil((($estimadoBase * 0.6) + ($promedioHistorico * 0.4)) * $factorEvento)
                : ceil($estimadoBase * $factorEvento);

            $sugerencias[] = [
                'producto' => $p,
                'historico' => $promedioHistorico ? round($promedioHistorico, 1) : 'Sin historial previo',
                'sugerido' => max(1, $cantidadSugerida),
                'alcanza' => $p->stock_actual >= $cantidadSugerida,
            ];
        }

        return view('analitica.index', compact('sugerencias', 'invitados', 'tipoEvento'));
    }
}
