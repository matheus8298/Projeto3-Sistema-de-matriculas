<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard de Matrículas</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen p-8">
    
    <div class="max-w-4xl mx-auto bg-white p-6 rounded shadow-md">
        
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Todas as Matrículas</h1>
            <!-- Link para voltar ao formulário -->
            <a href="/matriculas" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                + Nova Matrícula
            </a>
        </div>

        <!-- Mensagem de sucesso -->
        @if(session('sucesso'))
            <div class="bg-green-100 text-green-700 p-4 rounded mb-4">
                {{ session('sucesso') }}
            </div>
        @endif

        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-200">
                    <th class="p-3 border-b">ID</th>
                    <th class="p-3 border-b">Nº Matrícula</th>
                    <th class="p-3 border-b">Aluno</th>
                    <th class="p-3 border-b">Curso</th>
                    <th class="p-3 border-b">Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($matriculas as $matricula)
                <tr class="hover:bg-gray-50">
                    <td class="p-3 border-b">{{ $matricula->id }}</td>
                    <td class="p-3 border-b font-bold text-blue-600">{{ $matricula->numero_matricula }}</td>
                    <td class="p-3 border-b">{{ $matricula->nome_aluno }}</td>
                    <td class="p-3 border-b">{{ $matricula->curso }}</td>
                    <td class="p-3 border-b">
                        <!-- Formulário de deletar -->
                        <form action="/matriculas/{{ $matricula->id }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir esta matrícula?')">
                            @csrf
                            @method('DELETE') <!-- Obrigatório para simular o verbo DELETE -->
                            <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">
                                Remover
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        @if($matriculas->isEmpty())
            <p class="text-center text-gray-500 mt-4">Nenhuma matrícula cadastrada ainda.</p>
        @endif

    </div>
</body>
</html>