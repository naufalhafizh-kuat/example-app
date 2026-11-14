<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Project</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { text-align: center; margin-bottom: 4px; }
        p.sub { text-align: center; margin-top: 0; color: #555; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 6px; text-align: left; vertical-align: top; }
        th { background: #FFC107; }
    </style>
</head>
<body>
    <h2>Data Project</h2>
    <p class="sub">Universitas Pamulang - Sistem Informasi</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Title</th>
                <th>Description</th>
                <th>Teknologi</th>
                <th>Image</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($projects as $i => $p)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $p->title }}</td>
                <td>{{ $p->description }}</td>
                <td>{{ $p->teknologi }}</td>
                <td>{{ $p->image }}</td>
                <td>{{ $p->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>