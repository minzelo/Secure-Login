<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Secure Login')</title>
    <style>
        :root {
            color-scheme: light;
            --bg: #0f172a;
            --card: #ffffff;
            --accent: #0ea5e9;
            --text: #0f172a;
            --muted: #64748b;
            --border: #e2e8f0;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Poppins", "Segoe UI", sans-serif;
            background:
                radial-gradient(circle at top left, rgba(14, 165, 233, 0.25), transparent 45%),
                radial-gradient(circle at bottom right, rgba(59, 130, 246, 0.2), transparent 40%),
                var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .shell {
            width: 100%;
            max-width: 440px;
        }
        .brand {
            color: #e2e8f0;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            font-size: 0.75rem;
            margin-bottom: 16px;
        }
        .card {
            background: var(--card);
            border-radius: 20px;
            padding: 28px;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.25);
            border: 1px solid rgba(148, 163, 184, 0.2);
        }
        h1 {
            margin: 0 0 6px;
            font-size: 1.5rem;
        }
        p.subtitle {
            margin: 0 0 20px;
            color: var(--muted);
            font-size: 0.95rem;
        }
        label {
            display: block;
            font-size: 0.85rem;
            margin: 14px 0 6px;
            color: var(--muted);
        }
        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px 14px;
            border-radius: 12px;
            border: 1px solid var(--border);
            font-size: 0.95rem;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.2);
        }
        .row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 14px;
            gap: 12px;
        }
        .checkbox {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            color: var(--muted);
        }
        .btn {
            width: 100%;
            border: none;
            padding: 12px 16px;
            border-radius: 12px;
            background: var(--accent);
            color: #fff;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            margin-top: 18px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 24px rgba(14, 165, 233, 0.3);
        }
        .link {
            color: var(--accent);
            text-decoration: none;
            font-weight: 600;
        }
        .alert {
            background: #fee2e2;
            color: #b91c1c;
            padding: 10px 12px;
            border-radius: 10px;
            font-size: 0.85rem;
        }
    </style>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body>
    <div class="shell">
        <div class="brand">Secure Login</div>
        <div class="card">
            @yield('content')
        </div>
    </div>
</body>
</html>
