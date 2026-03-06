<?php
use App\Http\Controllers\Auth\RegisteredUserController;
// rutas de el controlador de ligas y equipos
use App\Http\Controllers\LigaController;
use App\Http\Controllers\EquipoController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/********** Rutas para ligas **********/
Route::get('/ligas',[LigaController::class, 'index']);
// ruta que viene del boton de agregar liga y lo mando al controlador para que me muestre el formulario de creacion de liga



Route::get('/ligas/create', [LigaController::class, 'create']);
// ruta que viene del boton de agregar liga y lo mando al controlador para que me muestre el formulario de creacion de liga, esta ruta es la que se llama en el boton de agregar liga, y lo mando al controlador para que me muestre el formulario de creacion de liga


Route::post('/ligas', [LigaController::class, 'store']);
//ruta que viene del formulario de cracion, como viene ya por metodo post, el nombre de la ruta es el mismo que el del index, pero con metodo post, y lo mando al controlador para que me guarde la liga en la base de datos

Route::get('/ligas/show/{liga}', [LigaController::class, 'show']);
// ruta que se crea en el boton de ver detalles y de aca de la ruta lo mando al controlador de mostrar

Route::get('/ligas/edit/{liga}', [LigaController::class, 'edit']);
// ruta que se crea en el boton de editar liga y lo mando al controlador para que  muestre el formulario de edicion, y tengo que mandarle el id para que el controlador sepa que liga es la que quiero 

Route::put('/ligas/{liga}', [LigaController::class, 'update']);

Route::delete('/ligas/{liga}', [LigaController::class, 'destroy']);


/********** Rutas para Equipos **********/

Route::get('/equipos',[EquipoController::class, 'index']);

Route::get('/equipos/create', [EquipoController::class, 'create']);

Route::post('/equipo', [EquipoController::class, 'store']);

Route::get('/equipos/show/{equipo}', [EquipoController::class, 'show']);

Route::get('/equipos/edit/{equipo}', [EquipoController::class, 'edit']);

Route::put('/equipos/{equipo}', [EquipoController::class, 'update']);

Route::delete('/equipos/{equipo}', [EquipoController::class, 'destroy']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
});

require __DIR__.'/auth.php';
