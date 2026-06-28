<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <table border=1>
        <thead>
            <tr>
                <th>Sr.no</th>
                <th>Name</th>
                <th>Email</th>
                <th>Address</th>
                <th>Phone</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            
              @foreach($order as $i)
              <tr>
                <td>{{ $i->id }}</td>
                <td>{{ $i->name }}</td>
                <td>{{ $i->email }}</td>
                <td>{{ $i->address }}</td>
                <td>{{ $i->phone }}</td>
                <td>
                    <a href="{{route('checkout.edit',$i->id)  }}">Edit</a>
                </td>
                <td>
                    <a href="{{ route('checkout.delete',$i->id) }}">Delete</a>
                </td>
              </tr>
              @endforeach
            
        </tbody>
    </table>
    
</body>
</html>