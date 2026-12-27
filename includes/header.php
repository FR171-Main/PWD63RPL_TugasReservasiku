<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $page_title ?? 'ReservasiKu' ?></title>
    <link rel="stylesheet" href="/aplikasi_reservasi_m01/assets/bootstrap/css/bootstrap.min.css">
    <style>
        body { background: #f1f5f9; }
        .layout { display: flex; min-height: calc(100vh - 56px); }
        .sidebar { width: 240px; background: #fff; border-right: 1px solid #e2e8f0; padding: 20px; }
        .sidebar a { display: block; padding: 10px 12px; color: #334155; text-decoration: none; border-radius: 8px; margin-bottom: 4px; }
        .sidebar a:hover, .sidebar a.active { background: #eff6ff; color: #2563eb; font-weight: 500; }
        .content { flex: 1; padding: 28px; }
        .card { border: none; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.06); }
        .stat { font-size: 28px; font-weight: bold; margin-top: 4px; }
    </style>
</head>
<body>
