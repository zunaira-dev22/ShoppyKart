<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <form action="{{ route ('category.update',$category->id)}}" method="post">
@csrf
<label for="">Name</label>
<input type="text" name="name" value="{{ $category->name }}">
<label for="">Emoji</label>
<input type="text" name="emoji" value="{{ $category->emoji }}">
<button type="submit">Save</button>
    </form>
    
</body>
</html>