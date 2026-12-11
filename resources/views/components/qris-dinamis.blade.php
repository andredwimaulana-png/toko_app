@props(['payload', 'ukuran' => 260])

@php($idQr = 'qr-' . \Illuminate\Support\Str::random(8))

{{-- Kotak putih di sekeliling QR = "quiet zone", supaya mudah dipindai --}}
<div class="d-inline-block bg-white border rounded p-3 mb-2">
    <div id="{{ $idQr }}"></div>
</div>

<div id="{{ $idQr }}-error" class="alert alert-danger py-2 small d-none">
    QR gagal dimuat. Periksa koneksi internet, lalu muat ulang halaman.
</div>

@once
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
@endonce

<script>
    (function () {
        var el  = document.getElementById(@json($idQr));
        var err = document.getElementById(@json($idQr . '-error'));

        try {
            if (typeof QRCode === 'undefined') {
                throw new Error('Pustaka QR tidak termuat');
            }

            new QRCode(el, {
                text: @json($payload),
                width: {{ (int) $ukuran }},
                height: {{ (int) $ukuran }},
                colorDark: '#000000',
                colorLight: '#ffffff',
                correctLevel: QRCode.CorrectLevel.M
            });
        } catch (e) {
            el.parentElement.classList.add('d-none');
            err.classList.remove('d-none');
        }
    })();
</script>