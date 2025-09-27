<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Approved</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }

        .container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #28a745;
        }

        .success-icon {
            font-size: 48px;
            color: #28a745;
            margin-bottom: 10px;
        }

        h1 {
            color: #28a745;
            margin: 0;
        }

        .order-details {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
        }

        .order-item {
            display: flex;
            justify-content: space-between;
            margin: 10px 0;
            padding: 5px 0;
            border-bottom: 1px solid #dee2e6;
        }

        .total {
            font-weight: bold;
            font-size: 1.1em;
            color: #28a745;
        }

        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
            text-align: center;
            color: #6c757d;
        }

        .btn {
            display: inline-block;
            padding: 12px 24px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }

        .btn:hover {
            background-color: #218838;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <div class="success-icon">✅</div>
            <h1>Pesanan Anda Telah Disetujui!</h1>
        </div>

        <p>Halo {{ $customerName }},</p>

        <p>Kabar baik! Pesanan Anda dengan nomor <strong>#{{ $order->id }}</strong> telah disetujui dan sedang
            diproses.</p>

        <div class="order-details">
            <h3>Detail Pesanan:</h3>

            <div class="order-item">
                <span>Nomor Pesanan:</span>
                <span><strong>#{{ $order->id }}</strong></span>
            </div>

            <div class="order-item">
                <span>Tanggal Pesanan:</span>
                <span>{{ $order->created_at->format('d M Y, H:i') }}</span>
            </div>

            @if (isset($order->total_amount))
                <div class="order-item total">
                    <span>Total:</span>
                    <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
            @endif

            @if (isset($order->delivery_address))
                <div class="order-item">
                    <span>Alamat Pengiriman:</span>
                    <span>{{ $order->delivery_address }}</span>
                </div>
            @endif
        </div>

        <p>Kami Akan Menginformasikan Lebih Lanjut Ke Dalam Email Anda.</p>

        <p>Pesanan Anda akan segera diproses dan dikirim. Kami akan mengirimkan informasi tracking setelah pesanan
            dikirim.</p>

        <p>Jika Anda memiliki pertanyaan, jangan ragu untuk menghubungi tim customer service kami.</p>

        <div class="footer">
            <p>Terima kasih telah berbelanja dengan kami!</p>
            <p>
                <strong>{{ config('app.name') }}</strong><br>
                Email: {{ config('mail.from.address') }}<br>
                Website: {{ config('app.url') }}
            </p>
        </div>
    </div>
</body>

</html>
