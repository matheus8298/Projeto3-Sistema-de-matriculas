<!DOCTYPE html>
<html lang="pt-br">
    
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Matrícula</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded shadow-md w-full max-w-md">
        <h1 class="text-2xl font-bold mb-6">Criar Matrícula</h1>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
              {{ $errors->first() }}
            </div>
        @endif
        
        <form method="POST" action="/matriculas">   
            @csrf
            <div class="mb-4">
                <label for="nome_aluno" class="block text-gray-700 font-bold mb-2">Nome do Aluno:</label>
                <input type="text" id="nome_aluno" name="nome_aluno" class="w-full px-3 py-2 border rounded" required>
            </div>
            <div class="mb-4">
                <label for="curso" class="block text-gray-700 font-bold mb-2">Curso:</label>
                <input type="text" id="curso" name="curso" class="w-full px-3 py-2 border rounded" required>
            </div>
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Cadastrar</button>
            
            <div class="mt-6 text-center">
                <a href="/dashboard" class="text-blue-500 hover:underline">Ver todas as Matrículas</a>
            </div>

        </form>
        @if(session('sucesso'))
            <div class="mt-4 p-4 bg-green-100 text-green-700 rounded">
                {{ session('sucesso') }}
            </div>
        @endif
    </div>
</body>
</html>