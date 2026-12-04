<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{DashboardController,MascotaController,CategoriaController,SolicitudController,EmpresaController,UsuarioController};
Route::get('/',fn()=>redirect()->route('dashboard'));
Route::middleware(['auth'])->group(function(){
 Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');
 Route::resource('mascotas',MascotaController::class)->except(['show']);
 Route::resource('categorias',CategoriaController::class)->except(['show']);
 Route::get('solicitudes',[SolicitudController::class,'index'])->name('solicitudes.index');
 Route::get('solicitudes/create',[SolicitudController::class,'create'])->name('solicitudes.create');
 Route::post('solicitudes',[SolicitudController::class,'store'])->name('solicitudes.store');
 Route::patch('solicitudes/{solicitud}',[SolicitudController::class,'update'])->name('solicitudes.update');
 Route::delete('solicitudes/{solicitud}',[SolicitudController::class,'destroy'])->name('solicitudes.destroy');
 Route::middleware('role:Administrador')->group(function(){
  Route::get('/empresa',[EmpresaController::class,'edit'])->name('empresa.edit');
  Route::put('/empresa',[EmpresaController::class,'update'])->name('empresa.update');
  Route::get('/usuarios',[UsuarioController::class,'index'])->name('usuarios.index');
  Route::patch('/usuarios/{usuario}',[UsuarioController::class,'update'])->name('usuarios.update');
 });
});
require __DIR__.'/auth.php';
