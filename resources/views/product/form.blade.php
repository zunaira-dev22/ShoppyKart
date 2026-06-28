<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Product</title>
</head>
<body>
    <form action="{{ route('product.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        <label for="">Category</label>
        <select name="category" id="">
            <option value=""disabled selected>Select</option>
            @foreach($category as $i)
            <option value="{{ $i->name }}">{{ $i->name }}</option>
            @endforeach
        </select>
        <label for="">Product bg_color</label>
        <input type="color" name="bg_color">
        <label for="">Product Emoji</label>
        <input type="text" name="emoji">
        <label for="">Product Name</label>
        <input type="text" name="name">
        <label for="">Product Price</label>
        <input type="number" name="price">
        <label for="">Product Rate</label>
        <input type="number" name="rate">
        <label for="">Product Image</label>
        <input type="file" name="image">
        <label for="">Product Description</label>
        <textarea name="description" id="" cols="30" rows="10"></textarea>
        <button type="submit">Save</button>

       

    </form>
    
</body>
</html>