<!DOCTYPE html>
<html lang="es-PE">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reservas y Bloqueo Temporal | EventStock AI</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <style>
        body { background: #f6f4ef; color: #17251e; }
        .topbar { background: #17251e; color: #fff; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .box { background: #fff; border-radius: 12px; padding: 1.5rem; border: 1px solid rgba(23,37,30,0.1); margin-bottom: 1.5rem; }
        .grid-form { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; align-items: end; }
        .grid-form input, .grid-form select { width: 100%; padding: 0.65rem; border: 1px solid #ccc; border-radius: 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { text-align: left; padding: 0.75rem; border-bottom: 1px solid #eee; font-size: 0.9rem; }
        .badge-wait { background: #fff3cd; color: #856404; padding: 0.25rem 0.65rem; border-radius: 99px; font-size: 0.78rem; font-weight: 700; }
        .badge-ok { background: #d4edda; color: #155724; padding: 0.25rem 0.65rem; border-radius: 99px; font-size: 0.78rem; font-weight: 700; }
        .badge-off { background: #f8d7da; color: #721c24; padding: 0.25rem 0.65rem; border-radius: 99px; font-size: 0.78rem; font-weight: 700; }
    </style>
</head>
<body>
    <header class="topbar">
        <div><strong>EventStock AI</strong> · Reservas y Bloqueo Temporal (Sprint 3)</div>
        <a href="{{ url('/dashboard') }}" class="button outline" style="color:#fff; border-color:rgba(255,255,255,0.4); padding:0.4rem 0.9rem;">← Volver al panel</a>
    </header>

    <main class="layout" style="padding: 2rem 1.5rem;">
        @if(session('success'))
            <div style="background:#d4edda; color:#155724; padding:0.85rem; border-radius:8px; margin-bottom:1rem;">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div style="background:#f8d7da; color:#721c24; padding:0.85rem; border-radius:8px; margin-bottom:1rem;">{{ $errors->first() }}</div>
        @endif

        <!-- HU-01: Bloqueo temporal por 10 minutos -->
        <section class="box">
            <h2 style="margin-top:0;">Bloquear recurso por 10 minutos (HU-01)</h2>
            <p style="font-size:0.88rem; opacity:0.75; margin-bottom:1rem;">Retiene el mobiliario para evitar doble asignación mientras el cliente confirma el evento.</p>
            <form method="POST" action="{{ url('/reservas') }}" class="grid-form">
                @csrf
                <div>
                    <label>Recurso / Mobiliario</label>
                    <select name="producto_id" required>
                        @foreach($productos as $p)
                            <option value="{{ $p->id }}">{{ $p->nombre }} (Disp: {{ $p->stock_actual }})</option>
                        @endforeach
                    </select>
                </div>
                <div><label>Cliente / Evento</label><input type="text" name="cliente_evento" placeholder="Ej. Boda Familia Pérez" required></div>
                <div><label>Fecha del evento</label><input type="date" name="fecha_evento" required></div>
                <div><label>Cantidad</label><input type="number" name="cantidad" min="1" required></div>
                <div><button type="submit" class="button hero-button" style="width:100%;">Bloquear 10 min</button></div>
            </form>
        </section>

        <!-- HU-10: Confirmación y cancelación -->
        <section class="box">
            <h2 style="margin-top:0;">Gestión de reservas activas y confirmadas (HU-10)</h2>
            <table>
                <thead>
                    <tr>
                        <th>Evento / Cliente</th>
                        <th>Fecha Evento</th>
                        <th>Recurso</th>
                        <th>Cant.</th>
                        <th>Estado / Temporizador</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reservas as $r)
                    <tr>
                        <td><strong>{{ $r->cliente_evento }}</strong></td>
                        <td>{{ \Carbon\Carbon::parse($r->fecha_evento)->format('d/m/Y') }}</td>
                        <td>{{ $r->producto->nombre }}</td>
                        <td>{{ $r->cantidad }}</td>
                        <td>
                            @if($r->estado === 'bloqueada')
                                <span class="badge-wait">Bloqueada (<span class="countdown" data-expira="{{ $r->expira_en->toIso8601String() }}">10:00</span>)</span>
                            @elseif($r->estado === 'confirmada')
                                <span class="badge-ok">Confirmada</span>
                            @else
                                <span class="badge-off">Cancelada / Expirada</span>
                            @endif
                        </td>
                        <td style="display:flex; gap:0.4rem;">
                            @if($r->estado === 'bloqueada')
                                <form method="POST" action="{{ url('/reservas/'.$r->id.'/confirmar') }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="button hero-button" style="padding:0.35rem 0.7rem; font-size:0.8rem;">Confirmar</button>
                                </form>
                                <form method="POST" action="{{ url('/reservas/'.$r->id.'/cancelar') }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="button outline" style="padding:0.35rem 0.7rem; font-size:0.8rem;">Cancelar</button>
                                </form>
                            @elseif($r->estado === 'confirmada')
                                <form method="POST" action="{{ url('/reservas/'.$r->id.'/cancelar') }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="button outline" style="padding:0.35rem 0.7rem; font-size:0.8rem;">Anular y reintegrar</button>
                                </form>
                            @else
                                <span style="font-size:0.8rem; opacity:0.5;">Sin acciones</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" style="opacity:0.6;">No hay reservas registradas todavía.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </main>

    <script>
        setInterval(() => {
            document.querySelectorAll('.countdown').forEach(el => {
                const expira = new Date(el.dataset.expira).getTime();
                const diff = Math.floor((expira - Date.now()) / 1000);
                if (diff <= 0) {
                    el.textContent = '00:00';
                } else {
                    const m = String(Math.floor(diff / 60)).padStart(2, '0');
                    const s = String(diff % 60).padStart(2, '0');
                    el.textContent = `${m}:${s}`;
                }
            });
        }, 1000);
    </script>
</body>
</html>
