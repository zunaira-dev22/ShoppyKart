<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>checkout</title>
</head>
<body>
    <form action="{{ route('checkout.store') }}" method="post">
        @csrf
        <label for="">Name</label>
        <input type="text" name="name">
        <label for="">Email</label>
        <input type="text" name="email">
        <label for="">Address</label>
        <input type="text" name="address">
        <label for="">Phone</label>
        <input type="text" name="phone">
        
        <button type="submit">Place Order</button>
    </form>
    
</body>
</html>