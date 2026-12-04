<?php
namespace App\Http\Controllers;
use App\Models\Mascota; use App\Models\Categoria; use App\Models\Solicitud;
class DashboardController extends Controller {
 public function index(){ return view('dashboard',['mascotas'=>Mascota::count(),'categorias'=>Categoria::count(),'solicitudes'=>Solicitud::count(),'pendientes'=>Solicitud::where('estado','Pendiente')->count()]); }
}
