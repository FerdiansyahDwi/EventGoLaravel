<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Validasi Tiket</title>
    <style>
        body { font-family: sans-serif; background-color: #f3f4f6; text-align: center; padding: 20px; }
        .card { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); max-width: 400px; margin: 0 auto; }
        .success { color: #10b981; font-weight: bold; font-size: 24px; }
        .error { color: #ef4444; font-weight: bold; font-size: 24px; }
        .label { color: #6b7280; font-size: 14px; margin-top: 15px; }
        .value { color: #1f2937; font-size: 18px; font-weight: 600; }
        .event-img { width: 100%; height: 150px; object-fit: cover; border-radius: 10px; margin-bottom: 20px; }
    </style>
</head>
<body>

    <div class="card">
        @if($status == 'valid')
            <img src="{{ $order->event->image_url ?? 'https://via.placeholder.com/300' }}" class="event-img">
            
            <div class="success">✅ TIKET VALID</div>
            <p>ID Pesanan: #{{ $order->id }}</p>
            <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">

            <div class="label">Nama Event</div>
            <div class="value">{{ $order->event->title ?? '-' }}</div>

            <div class="label">Nama Pemesan</div>
            <div class="value">{{ $order->buyer_name }}</div>

            <div class="label">Jumlah Tiket</div>
            <div class="value">{{ $order->quantity }} Tiket</div>

            <div class="label">Status Pembayaran</div>
            <div class="value" style="color: blue;">LUNAS</div>
        @else
            <div style="font-size: 50px;">❌</div>
            <div class="error">TIKET TIDAK DITEMUKAN</div>
            <p>Kode QR ini tidak terdaftar di sistem kami.</p>
        @endif
    </div>

</body>
</html>