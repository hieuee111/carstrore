<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xác minh đơn hàng</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
        }
        .email-container {
            width: 100%;
            max-width: 600px;
            margin: 20px auto;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
        }
        .email-header {
            text-align: center;
            background-color: #4CAF50;
            color: #fff;
            padding: 10px 0;
            border-radius: 8px 8px 0 0;
        }
        .email-footer {
            text-align: center;
            font-size: 12px;
            color: #888;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <h1>Xác minh đơn hàng thành công!</h1>
        </div>
        {{-- <p>Chào {{ $order->name }},</p> --}}
        <p>Chúng tôi rất vui thông báo rằng đơn hàng của bạn đã được xác minh thành công!</p>
        {{-- <p><strong>Thông tin đơn hàng:</strong></p>
        <ul>
            <li><strong>Mã đơn hàng:</strong> {{ $order->id }}</li>
            <li><strong>Tên khách hàng:</strong> {{ $order->name }}</li>
            <li><strong>Ngày đặt hàng:</strong> {{ $order->created_at->format('d/m/Y') }}</li>
            <li><strong>Địa chỉ:</strong> {{ $order->address }}</li>
            <li><strong>Điện thoại:</strong> {{ $order->phone }}</li>
        </ul> --}}
        <p>Nếu bạn có bất kỳ thắc mắc nào, vui lòng liên hệ với chúng tôi qua email này hoặc số điện thoại hỗ trợ.</p>
        <p>Cảm ơn bạn đã sử dụng dịch vụ của chúng tôi!</p>
    </div>
</body>
</html>
