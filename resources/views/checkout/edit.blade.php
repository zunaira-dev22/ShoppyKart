<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
     <form action="{{ route('checkout.update',$order->id) }}" method="post">
        @csrf
        <label for="">Name</label>
        <input type="text" name="name" value={{ $order->name }}>
        <label for="">Email</label>
        <input type="text" name="email" value={{ $order->email }}>
        <label for="">Address</label>
        <input type="text" name="address" value={{ $order->address }}>
        <label for="">Phone</label>
        <input type="text" name="phone" value={{ $order->phone }}>
        
        <button type="submit">updated Order</button>
    </form>

    
</body>
</html>