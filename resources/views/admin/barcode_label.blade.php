<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Label Barcode</title>
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
    <style>
        body { font-family: Arial, sans-serif; margin: 10mm; }
        .grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 5mm; }
        .label { border: 1px dashed #999; padding: 3mm; text-align: center; break-inside: avoid; }
        .judul { font-size: 10pt; font-weight: bold; margin-bottom: 1mm; }
        svg { max-width: 100%; }
        .noprint { margin-bottom: 10px; }
        @media print { .noprint { display: none; } }
    </style>
</head>
<body>
    <div class="noprint">
        <button onclick="window.print()">Cetak Label</button>
        <a href="{{ route('admin.barcode') }}">Kembali</a>
    </div>

    <div class="grid">
        @foreach ($products as $p)
            <div class="label">
                <div class="judul">{{ $p->judul }}</div>
                <svg class="bc" data-code="{{ $p->barcode }}"></svg>
            </div>
        @endforeach
    </div>

    <script>
        document.querySelectorAll('svg.bc').forEach(s => {
            try { JsBarcode(s, s.dataset.code, { format: 'CODE128', height: 50, fontSize: 14 }); } catch (e) {}
        });
    </script>
</body>
</html>