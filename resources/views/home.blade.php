<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Laravel doce 12</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>
    <div class="max-w-2xl mx-auto px-4">
        {{-- <h1>bienvenidos a la pagina principal views Home </h1> --}}

        <x-alert type="warning">
            <x-slot name="title"><h1>Titulo de la alerta </h1></x-slot>
            <h1>Contenido de la alerta</h1> 
            <h1>Estams en el video N° 05 minuto 15:00 </h1>
        </x-alert>

    </div>
    
</body>

</html>
