<!DOCTYPE html>
<html lang="es-PE">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Recomendaciones IA Experimental | EventStock AI</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <style>
        body { background: #f6f4ef; color: #17251e; }
        .topbar { background: #17251e; color: #fff; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .box { background: #fff; border-radius: 12px; padding: 1.5rem; border: 1px solid rgba(23,37,30,0.1); margin-bottom: 1.5rem; }
        .grid-form { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; align-items: end; max-width: 650px; }
        .grid-form input, .grid-form select { width: 100%; padding: 0.65rem; border: 1px solid #ccc; border-radius: 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { text-align: left; padding: 0.75rem; border-bottom: 1px solid #eee; font-size: 0.9rem; }
        .tag-ok { background: #d4edda; color: #155724; padding: 0.25rem 0.6rem; border-radius: 99px; font-size: 0.78rem; font-weight: 600; }
        .tag-warn { background: #f8d7da; color: #721c24; padding: 0.25rem 0.6rem; border-radius: 99px; font-size: 0.78rem; font-weight: 600; }
    </style>
</head>
<body>
    <header class="topbar">
        <div><strong>EventStock AI</strong> · Analítica Predictiva Experimental (Sprint 5)</div>
        <a href="{{ url('/dashboard') }}" class="button outline" style="color:#fff; border-color:rgba(255,255,255,0.4); padding:0.4rem 0.9rem;">← Volver al panel</a>
    </header>

    <main class="layout" style="padding: 2rem 1.5rem;">
        <section class="box">
            <h2 style="margin-top:0;">Simulador de recomendación de consumo (HU-12)</h2>
            <p style="font-size:0.9rem; opacity:0.75; margin-bottom:1rem;">Calcula el mobiliario y decoración sugeridos combinando el aforo del evento con el historial de reservas confirmadas.</p>
            <form method="GET" action="{{ url('/analitica') }}" class="grid-form">
                <div>
                    <label>Cantidad de invitados</label>
                    <input type="number" name="invitados" min="10" max="1000" value="{{ $invitados }}" required>
                </div>
                <div>
                    <label>Tipo de evento</label>
                    <select name="tipo_evento">
                        <option value="boda" {{ $tipoEvento === 'boda' ? 'selected' : '' }}>Boda / Recepción (+15% margen)</option>
                        <option value="social" {{ $tipoEvento === 'social' ? 'selected' : '' }}>Celebración Social (Estándar)</option>
                        <option value="corporativo" {{ $tipoEvento === 'corporativo' ? 'selected' : '' }}>Evento Corporativo</option>
                    </select>
                </div>
                <div><button type="submit" class="button hero-button" style="width:100%;">Calcular sugerencia</button></div>
            </form>
        </section>

        <section class="box">
            <h3 style="margin-top:0;">Proyección sugerida para {{ $invitados }} invitados ({{ ucfirst($tipoEvento) }})</h3>
            <table>
                <thead>
                    <tr>
                        <th>Recurso / Pieza</th>
                        <th>Categoría</th>
                        <th>Promedio Histórico</th>
                        <th>Cantidad Sugerida (IA)</th>
                        <th>Stock Disponible</th>
                        <th>Cobertura</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sugerencias as $s)
                    <tr>
                        <td><strong>{{ $s['producto']->nombre }}</strong></td>
                        <td>{{ $s['producto']->categoria }}</td>
                        <td>{{ $s['historico'] }}</td>
                        <td><strong style="font-size:1.05rem;">{{ $s['sugerido'] }}</strong> {{ $s['producto']->unidad }}(s)</td>
                        <td>{{ $s['producto']->stock_actual }}</td>
                        <td>
                            @if($s['alcanza'])
                                <span class="tag-ok">Stock suficiente</span>
                            @else
                                <span class="tag-warn">Déficit de {{ $s['sugerido'] - $s['producto']->stock_actual }} unid.</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
