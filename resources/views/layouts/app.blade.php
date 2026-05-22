<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CRUD Hexagonal') — FakeStore</title>
    <style>
        :root {
            --color-bg: #0f172a;
            --color-surface: #1e293b;
            --color-surface-hover: #334155;
            --color-border: #334155;
            --color-primary: #6366f1;
            --color-primary-hover: #818cf8;
            --color-success: #10b981;
            --color-danger: #ef4444;
            --color-danger-hover: #f87171;
            --color-warning: #f59e0b;
            --color-text: #f1f5f9;
            --color-text-muted: #94a3b8;
            --color-accent: #38bdf8;
            --radius: 8px;
            --shadow: 0 4px 6px -1px rgba(0,0,0,0.3), 0 2px 4px -2px rgba(0,0,0,0.2);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: var(--color-bg);
            color: var(--color-text);
            min-height: 100vh;
        }

        /* ── Nav ── */
        nav {
            background: var(--color-surface);
            border-bottom: 1px solid var(--color-border);
            padding: 0 2rem;
            display: flex;
            align-items: center;
            gap: 2rem;
            height: 56px;
            position: sticky;
            top: 0;
            z-index: 50;
            backdrop-filter: blur(12px);
        }
        nav .brand {
            font-weight: 700;
            font-size: 1.15rem;
            background: linear-gradient(135deg, var(--color-primary), var(--color-accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-decoration: none;
        }
        nav a {
            color: var(--color-text-muted);
            text-decoration: none;
            font-size: .9rem;
            padding: .4rem .8rem;
            border-radius: var(--radius);
            transition: all .2s;
        }
        nav a:hover, nav a.active {
            color: var(--color-text);
            background: var(--color-surface-hover);
        }

        /* ── Main ── */
        .container {
            max-width: 1100px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }

        /* ── Alerts ── */
        .alert {
            padding: .75rem 1rem;
            border-radius: var(--radius);
            margin-bottom: 1.5rem;
            font-size: .9rem;
            border: 1px solid transparent;
        }
        .alert-success {
            background: rgba(16,185,129,.12);
            color: var(--color-success);
            border-color: rgba(16,185,129,.25);
        }

        /* ── Headings ── */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        .page-header h1 {
            font-size: 1.5rem;
            font-weight: 600;
        }

        /* ── Buttons ── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .5rem 1rem;
            border: none;
            border-radius: var(--radius);
            font-size: .85rem;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            transition: all .2s;
        }
        .btn-primary {
            background: var(--color-primary);
            color: #fff;
        }
        .btn-primary:hover { background: var(--color-primary-hover); }
        .btn-secondary {
            background: var(--color-surface-hover);
            color: var(--color-text);
        }
        .btn-secondary:hover { background: var(--color-border); }
        .btn-danger {
            background: var(--color-danger);
            color: #fff;
        }
        .btn-danger:hover { background: var(--color-danger-hover); }
        .btn-sm { padding: .35rem .7rem; font-size: .8rem; }

        /* ── Table ── */
        .table-wrap {
            background: var(--color-surface);
            border: 1px solid var(--color-border);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            text-align: left;
            padding: .75rem 1rem;
            font-size: .75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: var(--color-text-muted);
            background: var(--color-surface);
            border-bottom: 1px solid var(--color-border);
        }
        td {
            padding: .75rem 1rem;
            font-size: .875rem;
            border-bottom: 1px solid var(--color-border);
        }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: rgba(255,255,255,.02); }

        /* ── Cards ── */
        .card {
            background: var(--color-surface);
            border: 1px solid var(--color-border);
            border-radius: var(--radius);
            padding: 1.5rem;
            box-shadow: var(--shadow);
        }
        .card-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }
        .detail-row {
            display: flex;
            padding: .6rem 0;
            border-bottom: 1px solid var(--color-border);
            font-size: .9rem;
        }
        .detail-row:last-child { border-bottom: none; }
        .detail-label {
            width: 140px;
            flex-shrink: 0;
            color: var(--color-text-muted);
            font-weight: 500;
        }
        .detail-value {
            flex: 1;
        }

        /* ── Forms ── */
        .form-group {
            margin-bottom: 1.25rem;
        }
        .form-group label {
            display: block;
            font-size: .85rem;
            font-weight: 500;
            color: var(--color-text-muted);
            margin-bottom: .4rem;
        }
        .form-control {
            width: 100%;
            padding: .55rem .75rem;
            background: var(--color-bg);
            border: 1px solid var(--color-border);
            border-radius: var(--radius);
            color: var(--color-text);
            font-size: .9rem;
            transition: border-color .2s;
        }
        .form-control:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 3px rgba(99,102,241,.15);
        }
        textarea.form-control { resize: vertical; min-height: 80px; }
        select.form-control { appearance: none; }

        .form-actions {
            display: flex;
            gap: .75rem;
            margin-top: 1.5rem;
        }

        /* ── Badge ── */
        .badge {
            display: inline-block;
            padding: .2rem .55rem;
            border-radius: 999px;
            font-size: .75rem;
            font-weight: 500;
        }
        .badge-primary {
            background: rgba(99,102,241,.15);
            color: var(--color-primary-hover);
        }

        /* ── Product image ── */
        .product-thumb {
            width: 40px;
            height: 40px;
            object-fit: contain;
            border-radius: 4px;
            background: #fff;
            padding: 2px;
        }
        .product-image-lg {
            max-width: 220px;
            max-height: 220px;
            object-fit: contain;
            background: #fff;
            border-radius: var(--radius);
            padding: 8px;
        }

        /* ── Actions cell ── */
        .actions {
            display: flex;
            gap: .4rem;
        }

        /* ── Misc ── */
        .text-muted { color: var(--color-text-muted); }
        .text-truncate {
            max-width: 200px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .price { color: var(--color-success); font-weight: 600; }
    </style>
</head>
<body>
    <nav>
        <a href="/" class="brand">FakeStore CRUD</a>
        <a href="{{ route('products.index') }}"
           class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
            Productos
        </a>
        <a href="{{ route('carts.index') }}"
           class="{{ request()->routeIs('carts.*') ? 'active' : '' }}">
            Carritos
        </a>
    </nav>

    <main class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>
