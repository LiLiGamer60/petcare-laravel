<?php
namespace App\Http\Controllers;
use App\Models\Solicitud; use App\Models\Mascota; use Illuminate\Http\Request;
class SolicitudController extends Controller {
 public function index(){ $q=Solicitud::with(['usuario','mascota']); if(!auth()->user()->tieneRol('Administrador')&&!auth()->user()->tieneRol('Editor')) $q->where('user_id',auth()->id()); $solicitudes=$q->latest()->paginate(10); return view('solicitudes.index',compact('solicitudes')); }
 public function create(){ $mascotas=Mascota::where('estado','Disponible')->get(); return view('solicitudes.create',compact('mascotas')); }
 public function store(Request $r){ $d=$r->validate(['mascota_id'=>'required|exists:mascotas,id','mensaje'=>'required|string|max:1000']); $d['user_id']=auth()->id(); $d['estado']='Pendiente'; Solicitud::create($d); return redirect()->route('solicitudes.index')->with('success','Solicitud enviada.'); }
 public function update(Request $r,Solicitud $solicitud){ abort_unless(auth()->user()->tieneRol('Administrador')||auth()->user()->tieneRol('Editor'),403); $d=$r->validate(['estado'=>'required|in:Pendiente,Aprobada,Rechazada']); $solicitud->update($d); return back()->with('success','Estado actualizado.'); }
 public function destroy(Solicitud $solicitud){ abort_unless(auth()->id()==$solicitud->user_id||auth()->user()->tieneRol('Administrador'),403); $solicitud->delete(); return back()->with('success','Solicitud cancelada.'); }
}
