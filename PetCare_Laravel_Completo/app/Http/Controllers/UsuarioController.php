<?php
namespace App\Http\Controllers;
use App\Models\User; use App\Models\Rol; use Illuminate\Http\Request;
class UsuarioController extends Controller {
 public function index(){ $usuarios=User::with('roles')->paginate(15); $roles=Rol::all(); return view('usuarios.index',compact('usuarios','roles')); }
 public function update(Request $r,User $usuario){ $d=$r->validate(['rol_id'=>'required|exists:rol,id']); $usuario->roles()->sync([$d['rol_id']]); return back()->with('success','Rol actualizado.'); }
}
