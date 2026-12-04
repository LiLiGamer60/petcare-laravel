<?php
namespace App\Http\Controllers;
use App\Models\Empresa; use Illuminate\Http\Request;
class EmpresaController extends Controller {
 public function edit(){ $empresa=Empresa::firstOrCreate([],['nombre'=>'PetCare','descripcion'=>'Plataforma de adopción responsable','correo'=>'contacto@petcare.test']); return view('empresa.edit',compact('empresa')); }
 public function update(Request $r){ $d=$r->validate(['nombre'=>'required|string|max:120','descripcion'=>'nullable|string|max:1000','correo'=>'nullable|email|max:150','telefono'=>'nullable|string|max:30','direccion'=>'nullable|string|max:250','logo'=>'nullable|url|max:500']); $empresa=Empresa::firstOrCreate([]); $empresa->update($d); return back()->with('success','Configuración guardada.'); }
}
