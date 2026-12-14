<head>
    <meta charset="UTF-8">
     @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>@yield('title',"home")</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Tahoma, sans-serif; background: #f4f4f8; color: #222; margin: 0; }
        a { text-decoration: none; }
        header { background: #4a47a3; color: #fff; padding: 20px; }
        nav { max-width: 800px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; }
        nav h1 { margin: 0; font-size: 22px; }
        nav ul { list-style: none; display: flex; gap: 15px; margin: 0; padding: 0; }
        nav a { color: #fff; }
        .container { max-width: 800px; margin: 30px auto; padding: 0 15px; }
        .card { background: #fff; border-radius: 10px; padding: 20px; margin-bottom: 15px; box-shadow: 0 2px 6px rgba(0,0,0,0.08); }
        .card h2 { margin: 0 0 10px; }
        .card a { color: #4a47a3; }
        .badge { display: inline-block; font-size: 12px; padding: 3px 10px; border-radius: 20px; background: #eee; color: #555; }
        .badge.new { background: #d1f7d6; color: #1a7f37; }
        footer { text-align: center; padding: 20px; color: #888; }
    </style>
     {{-- MAIN --}}
    @yield('css')
</head>