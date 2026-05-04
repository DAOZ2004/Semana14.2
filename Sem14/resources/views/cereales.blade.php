<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

 <table>
      <thead>
       <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Precio</th>
       </tr>
      </thead>
      <tbody>
        @foreach($cereales as $cereal)
        <tr>
           <td>{{$cereal['id']}}</td>
           <td>{{$cereal['nombre']}}</td>
           <td>{{$cereal['precio']}}</td>
        </tr>
        @endforeach
      </tbody>
    </table>

    <h1>Series Super Sentai</h1>

    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Número de Serie</th>
        </tr>

        @foreach($SuperSentai as $serie)
        <tr>
            <td>{{ $serie['id'] }}</td>
            <td>{{ $serie['nombre'] }}</td>
            <td>{{ $serie['numeroSerie'] }}</td>
        </tr>
        @endforeach
    </table>
    
</body>
</html>