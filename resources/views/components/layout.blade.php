<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
  <header>
    <nav>
        <a href="/friends">Users</a>
       
        <a href="/about">About</a>
    </nav>
  </header>
  <main>
    {{$slot}}
  </main>
   
</body>
</html>