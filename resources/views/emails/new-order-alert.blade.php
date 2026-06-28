<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Order Alert</title>
</head>
<body>
    <h2>🔔 New Order Received!</h2>

    <p><strong>Customer Name:</strong> {{ $order->name }}</p>
    <p><strong>Email:</strong> {{ $order->email }}</p>
    <p><strong>Phone:</strong> {{ $order->phone }}</p>
    <p><strong>Address:</strong> {{ $order->address }}</p>

    <table border="1" cellpadding="8" style="border-collapse: collapse; width: 100%;">
        <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Qty</th>
        </tr>
        @foreach($order->orderProducts as $item)
        <tr>
            <td>{{ $item->name }}</td>
            <td>Rs. {{ $item->price }}</td>
            <td>{{ $item->quantity }}</td>
        </tr>
        @endforeach
    </table>

    <p><strong>Total: Rs. {{ $order->total }}</strong></p>

    <p>Please check the admin panel to process this order.</p>
</body>
</html>