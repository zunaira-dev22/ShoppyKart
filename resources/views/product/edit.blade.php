<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
      <form action="{{ route('product.update',$product->id) }}" method="post" enctype="multipart/form-data">
        @csrf
        <label for="">Category</label>
        <select name="category" id="">
         
            @foreach ($category as $i )
            <option value="{{ $i->name }}" {{ $i->name === $product->category ? 'selected' : ''}}>{{ $i->name }}</option>
                
            @endforeach
        </select>
        <label for="">Product bg_color</label>
        <input type="color" name="bg_color" value="{{$product->bg_color}}">
        <label for="">Product Emoji</label>
        <input type="text" name="emoji" value="{{ $product->emoji }}">
        <label for="">Product Name</label>
        <input type="text" name="name" value="{{ $product->name }}">
        <label for="">Product Price</label>
        <input type="number" name="price" value="{{ $product->price }}">
        <label for="">Product Rate</label>
        <input type="number" name="rate" value="{{ $product->rate }}">
        <h2>Already Upload Image </h2>
        <img src="{{ asset('images/'.$product->image) }}" width="100px"  alt="" >
        <label for="">Product Image</label>
        <input type="file" name="image">
        <label for="">Product Description</label>
        <textarea name="description" id="" cols="30" rows="10">{{ $product->description }}</textarea>
        <button type="submit">Save</button>

    </form>

    
</body>
</html>