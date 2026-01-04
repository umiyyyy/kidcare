<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bidan Posyandu</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            display: flex;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background: #2E7D32;
            height: 100vh;
            padding: 20px;
            color: white;
            position: fixed;
        }

        .sidebar a {
            display: block;
            padding: 12px;
            margin: 8px 0;
            background: #1B5E20;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 16px;
        }

        .content {
            margin-left: 250px;
            padding: 25px;
            width: calc(100% - 250px);
            background: #F4F4F4;
            min-height: 100vh;
        }
    </style>
</head>

<body>


    <!-- Konten Halaman -->
    <div class="content">
        @yield('content')
    </div>

</body>
</html>
