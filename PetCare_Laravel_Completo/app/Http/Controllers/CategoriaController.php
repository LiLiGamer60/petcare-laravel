<?php
namespace App\Http\Controllers;
use App\Models\Categoria; use Illuminate\Http\Request;
class CategoriaController extends Controller {
 public function index(){ $categorias=Categoria::withCount('mascotas')->paginate(10); return view('categorias.index',compact('categorias')); }
 public function create(){ return view('categorias.form',['categoria'=>new Categoria]); }
 public function store(Request $r){ Categoria::create($r->validate(['nombre'=>'required|string|max:80|unique:categorias','descripcion'=>'nullable|string'])); return redirect()->route('categorias.index')->with('success','Categoría creada.'); }
 public function edit(Categoria $categoria){ return view('categorias.form',compact('categoria')); }
 public function update(Request $r,Categoria $categoria){ $categoria->update($r->validate(['nombre'=>'required|string|max:80|unique:categorias,nombre,'.$categoria->id,'descripcion'=>'nullable|string'])); return back()->with('success','Categoría actualizada.'); }
 public function destroy(Categoria $categoria){ if($categoria->mascotas()->exists()) return back()->withErrors('No se puede eliminar: tiene mascotas asociadas.'); $categoria->delete(); return back()->with('success','Categoría eliminada.'); }
}
