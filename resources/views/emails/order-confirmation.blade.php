<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Email</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; padding:20px;">
    <h2>Thank You. {{ $order->name }}!</h2>
<p>Your order is successfuly place..</p>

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
<p>Delivery Address: {{ $order->address }}</p>
</body>
</html>