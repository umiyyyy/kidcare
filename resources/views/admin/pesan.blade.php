<!DOCTYPE html>
<html>
<head>
    <title>Input Pesan Admin</title>
</head>
<body>
    <h1>Kirim Pesan</h1>

    <form method="POST" action="/admin/pesan">
        @csrf
        <label>Judul:</label>
        <input type="text" name="judul" required><br><br>

        <label>Isi Pesan:</label>
        <textarea name="isi" required></textarea><br><br>

        <button type="submit">Kirim</button>
    </form>
</body>
</html>
