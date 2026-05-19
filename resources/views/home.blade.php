<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document Management System</title>
    @livewireStyles
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f3f4f6; }
        .navbar {
            background: linear-gradient(135deg, #1e3a5f 0%, #2c5282 100%);
            padding: 15px 30px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar h1 { font-size: 20px; }
        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            margin-left: 10px;
            border-radius: 6px;
            background: rgba(255,255,255,0.1);
            transition: background 0.2s;
        }
        .nav-links a:hover { background: rgba(255,255,255,0.2); }
        .container { padding: 20px; }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>ONGC Document Management System</h1>
        <div class="nav-links">
            <a href="/documents">Documents</a>
            <a href="/organogram">Organogram</a>
        </div>
    </nav>
    <div class="container">
        @livewire('folder-browser')
    </div>
    @livewireScripts
</body>
</html>