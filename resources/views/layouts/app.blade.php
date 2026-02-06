<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengelolaan Basis Data</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }
    </style>
</head>

<body style="margin: 0; background: #f8f9fa;">
    <nav style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: white; box-shadow: 0 4px 20px rgba(0,0,0,0.15); position: sticky; top: 0; z-index: 100;">
        <div style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
            <div style="display: flex; justify-content: space-between; align-items: center; height: 70px;">
                <div style="display: flex; align-items: center;">
                    <h1 style="font-size: 24px; font-weight: 700; margin: 0; letter-spacing: -0.5px; font-family: 'Poppins', sans-serif;">📊 Pengelolaan DB</h1>
                </div>
                <div style="display: flex; gap: 30px;">
                    <a href="{{ url('/') }}"
                        style="color: white; text-decoration: none; font-weight: 500; padding: 8px 16px; border-radius: 8px; transition: all 0.3s; font-family: 'Poppins', sans-serif;"
                        onmouseover="this.style.background='rgba(255,255,255,0.1)'; this.style.transform='translateY(-2px)'"
                        onmouseout="this.style.background='transparent'; this.style.transform='translateY(0)'">Home</a>
                    <a href="{{ url('/pelanggan') }}"
                        style="color: white; text-decoration: none; font-weight: 500; padding: 8px 16px; border-radius: 8px; transition: all 0.3s; font-family: 'Poppins', sans-serif;"
                        onmouseover="this.style.background='rgba(255,255,255,0.1)'; this.style.transform='translateY(-2px)'"
                        onmouseout="this.style.background='transparent'; this.style.transform='translateY(0)'">Pelanggan</a>
                    <a href="{{ url('/produk') }}"
                        style="color: white; text-decoration: none; font-weight: 500; padding: 8px 16px; border-radius: 8px; transition: all 0.3s; font-family: 'Poppins', sans-serif;"
                        onmouseover="this.style.background='rgba(255,255,255,0.1)'; this.style.transform='translateY(-2px)'"
                        onmouseout="this.style.background='transparent'; this.style.transform='translateY(0)'">Produk</a>
                    <a href="{{ url('/penjualan') }}"
                        style="color: white; text-decoration: none; font-weight: 500; padding: 8px 16px; border-radius: 8px; transition: all 0.3s; font-family: 'Poppins', sans-serif;"
                        onmouseover="this.style.background='rgba(255,255,255,0.1)'; this.style.transform='translateY(-2px)'"
                        onmouseout="this.style.background='transparent'; this.style.transform='translateY(0)'">Penjualan</a>
                </div>
            </div>
        </div>
    </nav>

    @yield('content')
</body>

</html>