<!DOCTYPE html>
<html lang="es-PE">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Catálogo y Control de Stock | EventStock AI</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <style>
        body { background: #f6f4ef; color: #17251e; }
        .topbar { background: #17251e; color: #fff; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .box { background: #fff; border-radius: 12px; padding: 1.5rem; border: 1px solid rgba(23,37,30,0.1); margin-bottom: 1.5rem; }
        .grid-form { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 0.9rem; align-items: end; }
        .grid-form input, .grid-form select { width: 100%; padding: 0.6rem; border: 1px solid #ccc; border-radius: 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { text-align: left; padding: 0.75rem; border-bottom: 1px solid #eee; font-size: 0.9rem; }
        .badge-ok { background: #d4edda; color: #155724; padding: 0.25rem 0.6rem; border-radius: 99px; font-size: 0.78rem; font-weight: 600; }
        .badge-low { background: #fff3cd; color: #856404; padding: 0.25rem 0.6rem; border-radius: 99px; font-size: 0.78rem; font-weight: 600; }
        .badge-out { background: #f8d7da; color: #721c24; padding: 0.25rem 0.6rem; border-radius: 99px; font-size: 0.78rem; font-weight: 600; }
    </style>
</head>
<body>
    <header class="topbar">
        <div><strong>EventStock AI</strong> · Catálogo e Inventario (Sprint 2)</div>
        <a href="{{ url('/dashboard') }}" class="button outline" style="color:#fff; border-color:rgba(255,255,255,0.4); padding:0.4rem 0.9rem;">← Volver al panel</a>
    </header>

    <main class="layout" style="padding: 2rem 1.5rem;">
        @if(session('success'))
            <div style="background:#d4edda; color:#155724; padding:0.85rem; border-radius:8px; margin-bottom:1rem;">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div style="background:#f8d7da; color:#721c24; padding:0.85rem; border-radius:8px; margin-bottom:1rem;">{{ $errors->first() }}</div>
        @endif

        <section class="box">
            <h2 style="margin-top:0;">Agregar pieza al catálogo (HU-09)</h2>
            <form method="POST" action="{{ url('/inventario') }}" class="grid-form">
                @csrf
                <div><label>Nombre de pieza</label><input type="text" name="nombre" placeholder="Ej. Silla Tiffany" required></div>
                <div>
                    <label>Categoría</label>
                    <select name="categoria">
                        <option value="Mobiliario">Mobiliario</option>
                        <option value="Decoración">Decoración</option>
                        <option value="Iluminación">Iluminación</option>
                    </select>
                </div>
                <div><label>Precio alquiler (S/)</label><input type="number" step="0.01" name="precio_alquiler" required></div>
                <div><label>Stock inicial</label><input type="number" name="stock_actual" min="0" required></div>
                <div><label>Stock mínimo</label><input type="number" name="stock_minimo" min="1" value="5" required></div>
                <div><label>Unidad</label><input type="text" name="unidad" value="unidad" required></div>
                <div><button type="submit" class="button hero-button" style="width:100%;">Guardar producto</button></div>
            </form>
        </section>

        <section class="box">
            <h2 style="margin-top:0;">Existencias y movimientos de stock (HU-02)</h2>
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th>Alquiler</th>
                        <th>Stock Actual</th>
                        <th>Estado</th>
                        <th>Registrar Entrada / Salida</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($productos as $p)
                    <tr>
                        <td><strong>{{ $p->nombre }}</strong><br><small style="opacity:0.7;">{{ $p->descripcion }}</small></td>
                        <td>{{ $p->categoria }}</td>
                        <td>S/ {{ number_format($p->precio_alquiler, 2) }}</td>
                        <td><strong>{{ $p->stock_actual }}</strong> {{ $p->unidad }}(s)</td>
                        <td>
                            @if($p->stock_actual == 0)
                                <span class="badge-out">Agotado</span>
                            @elseif($p->stock_actual <= $p->stock_minimo)
                                <span class="badge-low">Stock bajo</span>
                            @else
                                <span class="badge-ok">Disponible</span>
                            @endif
                        </td>
                        <td>
                            <form method="POST" action="{{ url('/inventario/'.$p->id.'/movimiento') }}" style="display:flex; gap:0.4rem; flex-wrap:wrap;">
                                @csrf
                                <select name="tipo" style="padding:0.35rem; border-radius:6px; border:1px solid #ccc;">
                                    <option value="entrada">+ Entrada</option>
                                    <option value="salida">- Salida</option>
                                </select>
                                <input type="number" name="cantidad" min="1" placeholder="Cant." style="width:70px; padding:0.35rem; border-radius:6px; border:1px solid #ccc;" required>
                                <input type="text" name="motivo" placeholder="Motivo" style="width:130px; padding:0.35rem; border-radius:6px; border:1px solid #ccc;" required>
                                <button type="submit" class="button outline" style="padding:0.35rem 0.7rem; font-size:0.8rem;">Aplicar</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </section>

        <section class="box">
            <h3 style="margin-top:0;">Últimos movimientos registrados</h3>
            <table>
                <thead><tr><th>Fecha</th><th>Producto</th><th>Tipo</th><th>Cantidad</th><th>Motivo</th></tr></thead>
                <tbody>
                    @forelse($movimientos as $m)
                    <tr>
                        <td>{{ $m->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $m->producto->nombre }}</td>
                        <td style="text-transform:uppercase; font-weight:600; color:{{ $m->tipo === 'entrada' ? '#155724' : '#721c24' }};">{{ $m->tipo }}</td>
                        <td>{{ $m->cantidad }}</td>
                        <td>{{ $m->motivo }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" style="opacity:0.6;">Aún no se registran movimientos manuales.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
