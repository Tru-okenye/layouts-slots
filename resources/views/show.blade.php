<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
  <h1>id {{$id}}</h1> 
  @if($user) 

  <h1>Age {{$user['age']}}</h1>
  @else
  <h1>user not found</h1>
  @endif

</body>
</html>

