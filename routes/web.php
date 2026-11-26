<?php
    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\MatriculaController;

    Route::get('/matriculas', [MatriculaController::class, 'criar'])->name('matriculas.criar');
    Route::post('/matriculas', [MatriculaController::class, 'salvar'])->name('matriculas.salvar');

    Route::get('/', function () {
        return redirect('/matriculas');
        
    });

    Route::get('/dashboard', [MatriculaController::class, 'listar'])->name('matriculas.dashboard');

    Route::delete('/matriculas/{id}', [MatriculaController::class, 'deletar'])->name('matriculas.deletar');