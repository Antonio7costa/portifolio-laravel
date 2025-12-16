<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Meu Portfólio</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 400px; }
        h1 { color: #ff2d20; margin-bottom: 5px; } /* Cor do Laravel */
        h2 { color: #555; font-size: 16px; margin-bottom: 20px; }
        ul { list-style: none; padding: 0; }
        li { background: #eee; margin: 5px 0; padding: 10px; border-left: 5px solid #ff2d20; }
    </style>
</head>
<body>

    <div class="card">
        <h1>{{ $nome }}</h1>
        <h2>Candidato a: {{ $vaga }}</h2>

        <h3>Minhas Competências:</h3>
        <ul>
            @foreach($habilidades as $item)
                <li>{{ $item }}</li>
            @endforeach
        </ul>
    </div>

</body>
</html>