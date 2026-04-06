<?php
// pages/buku-scan.php
include "koneksi/conn.php";
?>

<div class="content-wrapper">
    <h2 class="mb-4">Scan QR Code Buku</h2>
    
    <div class="row">
        <div class="col-md-6 mb-3">
            <div class="card p-3">
                <h5 class="text-center">Kamera Scanner</h5>
                <div id="reader" width="100%"></div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-3">
                <h5>Hasil Scan</h5>
                <hr>
                <div id="scanResult">
                    <p class="text-muted">Arahkan QR Code (ISBN) buku ke kamera...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let html5QrcodeScanner;

    function onScanSuccess(decodedText, decodedResult) {
        // Hentikan scan sementara saat memproses data
        try {
            html5QrcodeScanner.pause(true);
        } catch(err) {
            console.log("Scanner pause ignored (might be an image file scan)");
        }

        // Lakukan request AJAX untuk mencari buku berdasarkan ISBN
        $.ajax({
            url: "/nativePerpus/pages/buku-scan-ajax.php", // file untuk menangani AJAX
            type: "POST",
            data: { isbn: decodedText },
            success: function(response) {
                $("#scanResult").html(response);
                
                // Lanjutkan scan setelah 2 detik
                setTimeout(() => {
                    try { html5QrcodeScanner.resume(); } catch(err) {}
                }, 2000);
            },
            error: function() {
                $("#scanResult").html('<div class="alert alert-danger">Gagal menghubungi server.</div>');
                setTimeout(() => {
                    try { html5QrcodeScanner.resume(); } catch(err) {}
                }, 2000);
            }
        });
    }

    function onScanFailure(error) {
        // abaikan error jika sedang tidak menemukan qrcode
    }

    $(document).ready(function() {
        html5QrcodeScanner = new Html5QrcodeScanner(
            "reader",
            { fps: 10, qrbox: {width: 250, height: 250} },
            /* verbose= */ false
        );
        html5QrcodeScanner.render(onScanSuccess, onScanFailure);
    });
</script>