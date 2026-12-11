<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Uji QRIS Dinamis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5 text-center">
    <h4>Uji QRIS Dinamis</h4>
    <p class="text-muted">Nominal: <strong>Rp {{ number_format($nominal, 0, ',', '.') }}</strong></p>
    <x-qris-dinamis :payload="$payload" />
    <details class="mt-3">
        <summary>Teks QR</summary>
        <code class="d-block text-break">{{ $payload }}</code>
    </details>
</div>
</body>
</html>