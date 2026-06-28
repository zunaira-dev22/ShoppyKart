<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <table border="1">
        <thead>
            <tr>
                <th>Sr.no</th>
                <th>Category</th>
                <th>Background Color</th>
                <th>Emoji</th>
                <th>Product Name</th>
                <th>Price</th>
                <th>Rate</th>
                <th>Image</th>
                <th>Description</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($product as $i)
            <tr>
                <td>{{$loop->iteration }}</td>
                <td>{{ $i->category }}</td>
                <td>{{ $i->bg_color }}</td>
                <td>{{ $i->emoji }}</td>
                <td>{{ $i->name }}</td>
                <td>{{ $i->price }}</td>
                <td>{{ $i->rate }}</td>
                <td><img src="{{ asset('images/'.$i->image) }}" width="80px" alt="product image"></td>
                <td>{{ $i->description }}</td>
                <td>
                    <a href="{{ route('product.edit',$i->id) }}">Edit</a>
                </td>
                <td>
                    <a href="{{ route('product.delete',$i->id) }}">Delete</a>
                    
                </td>
            </tr>
       
            @endforeach
        </tbody>
    </table>
    
</body>
</html>