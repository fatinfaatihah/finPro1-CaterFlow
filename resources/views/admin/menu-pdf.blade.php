<!DOCTYPE html>
<html>
<head>
    <title>Laporan Menu</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; font-size: 12px; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body onload="window.print()">
    <h2>Daftar Menu CaterFlow</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Menu</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Min Porsi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($menus as $menu)
            <tr>
                <td>{{ $menu->id }}</td>
                <td>{{ $menu->name }}</td>
                <td>{{ $menu->category }}</td>
                <td>Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                <td>{{ $menu->min_portion }}</td>
                <td>{{ $menu->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>