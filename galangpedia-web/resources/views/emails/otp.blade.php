<div style="font-family:Arial,sans-serif;max-width:480px;margin:auto;padding:24px;border:1px solid #e5e5e5;border-radius:10px">
    <h2 style="margin-top:0">MLBB<span style="color:#1170c4">pedia</span></h2>
    {{ match($purpose) { 'register' => 'menyelesaikan pendaftaran', 'reset' => 'mengatur ulang password', default => 'masuk ke akunmu' } }}
    <p style="font-size:32px;font-weight:bold;letter-spacing:8px;text-align:center;background:#f3f6fa;padding:14px;border-radius:8px">{{ $code }}</p>
    <p>Kode berlaku {{ $minutes }} menit. Jangan bagikan kode ini kepada siapa pun.</p>
    <p style="color:#888;font-size:12px">Jika kamu tidak merasa memintanya, abaikan email ini.</p>
</div>
