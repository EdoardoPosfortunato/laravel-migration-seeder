<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
        <div class="d-flex flex-row gap-3 my-3 flex-wrap justify-content-around">
        @foreach ($trains as $train)

<h1>{{ $train['Azienda'] }}</h1>

        @endforeach
    </div>
</body>
</html>