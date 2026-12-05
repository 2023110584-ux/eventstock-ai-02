<!DOCTYPE html>
<html lang="es-PE">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mermas, Reportes y Alertas | EventStock AI</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <style>
        body { background: #f6f4ef; color: #17251e; }
        .topbar { background: #17251e; color: #fff; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .box { background: #fff; border-radius: 12px; padding: 1.5rem; border: 1px solid rgba(23,37,30,0.1); margin-bottom: 1.5rem; }
        .alert-box { background: #fff5f5; border: 1px solid #feb2b2; border-left: 5px solid #c53030; border-radius: 10px; padding: 1.2rem; margin-bottom: 1.5rem; }
        .grid-form { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 0.9rem; align-items: end; }
        .grid-form input, .grid-form select { width: 100%; padding: 0.6rem; border: 1px solid #ccc; border-radius: 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { text-align: left; padding: 0.75rem; border-bottom: 1px solid #eee; font-size: 0.9rem; }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body>
    <header class="topbar no-print">
        <div><strong>EventStock AI</strong> · Mermas, Reportes y Alertas (Sprint 4)</div>
        <a href="{{ url('/dashboard') }}" class="button outline" style="color:#fff; border-color:rgba(255,255,255,0.4); padding:0.4rem 0.9rem;">← Volver al panel</a>
    </header>

    <main class="layout" style="padding: 2rem 1.5rem;">
        @if(session('success'))
            <div class="no-print" style="background:#d4edda; color:#155724; padding:0.85rem; border-radius:8px; margin-bottom:1rem;">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="no-print" style="background:#f8d7da; color:#721c24; padding:0.85rem; border-radius:8px; margin-bottom:1rem;">{{ $errors->first() }}</div>
        @endif

        <!-- HU-04: Alertas de stock mínimo -->
        @if($alertas->count() > 0)
        <section class="alert-box">
            <h3 style="margin:0 0 0.5rem; color:#9b2c2c;">⚠️ Alertas de stock mínimo activo (HU-04)</h3>
            <ul style="margin:0; padding-left:1.2rem;">
                @foreach($alertas as $a)
                    <li><strong>{{ $a->nombre }}:</strong> Stock actual <strong>{{ $a->stock_actual }}</strong> (Mínimo requerido: {{ $a->stock_minimo }}).</li>
                @endforeach
            </ul>
        </section>
        @endif

        <!-- HU-11: Registro de mermas y devoluciones -->
        <section class="box no-print">
            <h2 style="margin-top:0;">Registrar merma o devolución (HU-11)</h2>
            <form method="POST" action="{{ url('/mermas') }}" class="grid-form">
                @csrf
                <div>
                    <label>Producto</label>
                    <select name="producto_id" required>
                        @foreach($productos as $p)
                            <option value="{{ $p->id }}">{{ $p->nombre }} (Stock: {{ $p->stock_actual }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>Tipo de registro</label>
                    <select name="tipo">
                        <option value="merma">Merma / Daño (Descuenta stock)</option>
                        <option value="devolucion">Devolución de evento (Suma stock)</option>
                    </select>
                </div>
                <div><label>Cantidad</label><input type="number" name="cantidad" min="1" required></div>
                <div><label>Motivo</label><input type="text" name="motivo" placeholder="Ej. Rotura en traslado" required></div>
                <div><label>Fecha</label><input type="date" name="fecha_registro" value="{{ date('Y-m-d') }}" required></div>
                <div><button type="submit" class="button hero-button" style="width:100%;">Registrar</button></div>
            </form>
        </section>

        <!-- HU-03: Reporte filtrable y exportable -->
        <section class="box">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem;">
                <h2 style="margin:0;">Reporte de mermas y devoluciones (HU-03)</h2>
                <button type="button" onclick="window.print()" class="button outline no-print">Imprimir / Exportar PDF</button>
            </div>

            <form method="GET" action="{{ url('/mermas') }}" class="grid-form no-print" style="margin-top:1rem; max-width:550px;">
                <div><label>Desde</label><input type="date" name="desde" value="{{ request('desde') }}"></div>
                <div><label>Hasta</label><input type="date" name="hasta" value="{{ request('hasta') }}"></div>
                <div><button type="submit" class="button hero-button">Filtrar fechas</button></div>
            </form>

            <table>
                <thead><tr><th>Fecha</th><th>Producto</th><th>Tipo</th><th>Cantidad</th><th>Motivo</th></tr></thead>
                <tbody>
                    @forelse($registros as $r)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($r->fecha_registro)->format('d/m/Y') }}</td>
                        <td><strong>{{ $r->producto->nombre }}</strong></td>
                        <td style="text-transform:uppercase; font-weight:600; color:{{ $r->tipo === 'merma' ? '#9b2c2c' : '#155724' }};">{{ $r->tipo }}</td>
                        <td>{{ $r->cantidad }}</td>
                        <td>{{ $r->motivo }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" style="opacity:0.6;">No hay registros en el periodo seleccionado.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
