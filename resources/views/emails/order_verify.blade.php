<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xác Nhận Đơn Hàng</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #333333;
        }

        .order-details {
            margin-top: 20px;
        }

        .order-details td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }

        .order-details th {
            text-align: left;
            padding: 8px;
            background-color: #f8f8f8;
        }

        .total {
            text-align: right;
            font-weight: bold;
            color: #e74c3c;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #888888;
        }

        .btn {
            display: inline-block;
            background-color: #3498db;
            color: #ffffff;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Xác Nhận Đơn Hàng #{{ $order->id }}</h2>
        <h3>Xin chào {{ $order->customer->name }}</h3>
        <p>Chúng tôi đã nhận được đơn hàng của bạn. Dưới đây là thông tin đơn hàng:</p>

        <table class="order-details" width="100%">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Tên sản phẩm</th>
                    <th>Giá tiền</th>
                    <th>Số lượng</th>
                    <th>Tổng tiền</th>
                </tr>
            </thead>
            <tbody>
                <?php $total = 0; ?>
                @foreach ($order->details as $detail)
                    <tr>
                        <td>{{ $loop->index + 1 }}</td>
                        <td>{{ $detail->car->name }}</td>
                        <td>{{ $detail->unit_price }}</td>
                        <td>{{ $detail->quantity }}</td>
                        <td>{{ number_format($detail->quantity * $detail->unit_price) }} VND</td>
                    </tr>
                    <?php
                    $total += $detail->quantity * $detail->unit_price;
                    ?>
                @endforeach
                <tr>
                    <th colspan="4">Tổng cộng</th>
                    <th>{{ number_format($total) }} VND</th>
                </tr>
            </tbody>
        </table>

        <a href="{{ route('order.verify', $token) }}" class="btn">Bấm vào đây để xác minh đơn hàng của bạn</a>

        <div style="justify-content: center;" class="footer">
            <p>Cảm ơn bạn đã mua hàng từ chúng tôi!</p>
        </div>
    </div>
</body>

</html>
