<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg: #4ea3db;
            --surface: #13162a;
            --surface2: #1a1e35;
            --border: rgba(255,255,255,0.07);
            --accent: #7c6af7;
            --accent2: #f7836a;
            --accent3: #4fd1c5;
            --text: #e8eaf6;
            --muted: #7b82a8;
            --success: #4fd1c5;
            --danger: #f7836a;
            --warning: #f6c90e;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        /* NAVBAR */
        nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.2rem 2.5rem;
            background: #e25f5f;
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
        }
        .nav-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            color: black;
            letter-spacing: -0.02em;
        }

        .nav-pill {
            background: rgba(124,106,247,0.15);
            border: 1px solid rgba(124,106,247,0.3);
            color: var(--accent);
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 0.3rem 0.8rem;
            border-radius: 999px;
        }

        /* CONTAINER */
        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 2.5rem 1.5rem;
        }

        /* ALERTS */
        .alert {
            padding: 1rem 1.4rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            animation: slideDown 0.4s ease;
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .alert-success {
            background: rgba(79,209,197,0.12);
            border: 1px solid rgba(79,209,197,0.3);
            color: var(--success);
        }
        .alert-success::before { content: '✓'; font-weight: 800; }

        /* PAGE HEADER */
        .page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-bottom: 2rem;
            gap: 1rem;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            font-weight: 700;
            letter-spacing: -0.03em;
            line-height: 1.1;
            color: black;
        }

        .page-subtitle {
            color: black;
            font-size: 0.85rem;
            margin-top: 0.3rem;
        }

        /* BUTTONS */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.65rem 1.4rem;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.88rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            border: none;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .btn-primary {
            background: green;
            color: #fff;
        }

        .btn-warning {
            background: #f38c06;
            color: black;
        }

        .btn-danger {
            background: #DB1A1A;
            color: black;
        }

        .btn-info {
            background: #79AE6F;
            color: black;
        }

        .btn-ghost {
            background: transparent;
            border: 1px solid var(--border);
            color: var(--muted);
        }
        .btn-ghost:hover { border-color: rgba(255,255,255,0.15); color: var(--text); }

        .btn-sm { padding: 0.4rem 0.85rem; font-size: 0.8rem; border-radius: 8px; }

        /* CARD */
        .card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 18px;
            overflow: hidden;
        }

        /* TABLE */
        table { width: 100%; border-collapse: collapse; }
        thead tr {
            background:black;
            border-bottom: 1px solid var(--border);
        }
        th {
            padding: 1rem 1.3rem;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: white;
            text-align: left;
        }
        td {
            padding: 1rem 1.3rem;
            font-size: 0.9rem;
            border-bottom: 1px solid var(--border);
            color: black;
            vertical-align: middle;
        }
        tbody tr { transition: background 0.15s; }
        tbody tr:hover { background: rgba(255,255,255,0.03); }
        tbody tr:last-child td { border-bottom: none; }

        .td-actions { display: flex; gap: 0.5rem; justify-content: center; }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--muted);
        }
        .empty-state .icon { font-size: 2.5rem; margin-bottom: 1rem; opacity: 0.4; }
        .empty-state p { font-size: 0.95rem; }

        /* BADGE */
        .badge {
            display: inline-block;
            padding: 0.25rem 0.7rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        

        /* FORMS */
        .form-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 2rem;
        }

        .form-group { margin-bottom: 1.4rem; }

        label {
            display: block;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: black;
            margin-bottom: 0.5rem;
        }

        input[type="text"],
        input[type="email"],
        select {
            width: 100%;
            padding: 0.8rem 1.1rem;
            background: black;
            border: 1px solid var(--border);
            border-radius: 10px;
            color: white;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.92rem;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        input:focus, select:focus {
            border-color: rgba(124,106,247,0.5);
            box-shadow: 0 0 0 3px rgba(124,106,247,0.1);
        }
        input::placeholder { color:white; }
        select option { background: var(--surface2); }

        .is-invalid { border-color: rgba(247,131,106,0.5) !important; }
        .invalid-feedback {
            color: var(--danger);
            font-size: 0.78rem;
            margin-top: 0.4rem;
            display: block;
        }

        .btn-full { width: 100%; justify-content: center; padding: 0.85rem; font-size: 0.95rem; }

        /* DETAIL TABLE */
        .detail-table { width: 100%; border-collapse: collapse; }
        .detail-table tr { border-bottom: 1px solid var(--border); }
        .detail-table tr:last-child { border-bottom: none; }
        .detail-table th {
            width: 35%;
            padding: 1rem 1.3rem;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: black;
            text-align: left;
            background: white;
        }
        .detail-table td {
            padding: 1rem 1.3rem;
            font-size: 0.92rem;
            color: black;
            border-bottom: none;
        }

        /* BACK LINK */
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            color: black;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            margin-bottom: 1.5rem;
            transition: color 0.2s;
        }

        /* ROW COUNT */
        .count-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(124,106,247,0.15);
            border: 1px solid rgba(124,106,247,0.2);
            color: var(--accent);
            font-size: 0.78rem;
            font-weight: 700;
            width: 28px; height: 28px;
            border-radius: 50%;
            margin-left: 0.5rem;
        }

        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        @media (max-width: 600px) { .form-row { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<nav>
    <a class="nav-brand" href="{{ route('students.index') }}">
        <span class="nav-title">StudentsHub</span>
    </a>
</nav>

<div class="container">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @yield('content')

</div>

</body>
</html>
