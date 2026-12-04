<?php
namespace App\Http\Controllers;
use App\Models\Mascota; use App\Models\Categoria; use Illuminate\Http\Request;
class MascotaController extends Controller {
 public function index(){ $mascotas=Mascota::with('categoria')->latest()->paginate(10); return view('mascotas.index',compact('mascotas')); }
 public function create(){ $categorias=Categoria::all(); return view('mascotas.create',compact('categorias')); }
 public function store(Request $r){ $d=$r->validate(['nombre'=>'required|string|max:100','especie'=>'required|string|max:50','raza'=>'nullable|string|max:80','edad'=>'nullable|integer|min:0','sexo'=>'required|in:Macho,Hembra,No especificado','estado'=>'required|in:Disponible,En proceso,Adoptado','descripcion'=>'nullable|string','categoria_id'=>'nullable|exists:categorias,id']); Mascota::create($d); return redirect()->route('mascotas.index')->with('success','Mascota registrada.'); }
 public function edit(Mascota $mascota){ $categorias=Categoria::all(); return view('mascotas.edit',compact('mascota','categorias')); }
 public function update(Request $r,Mascota $mascota){ $d=$r->validate(['nombre'=>'required|string|max:100','especie'=>'required|string|max:50','raza'=>'nullable|string|max:80','edad'=>'nullable|integer|min:0','sexo'=>'required|in:Macho,Hembra,No especificado','estado'=>'required|in:Disponible,En proceso,Adoptado','descripcion'=>'nullable|string','categoria_id'=>'nullable|exists:categorias,id']); $mascota->update($d); return redirect()->route('mascotas.index')->with('success','Datos actualizados.'); }
 public function destroy(Mascota $mascota){ $mascota->delete(); return back()->with('success','Registro eliminado.'); }
}
