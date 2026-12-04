<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder; use App\Models\User; use App\Models\Rol; use App\Models\Categoria; use App\Models\Mascota; use App\Models\Empresa; use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder {
 public function run():void {
  foreach(['Administrador','Editor','Cliente'] as $n) Rol::firstOrCreate(['nombre'=>$n]);
  $admin=User::firstOrCreate(['email'=>'admin@petcare.test'],['name'=>'Admin PetCare','password'=>Hash::make('PetCare2026!')]); $admin->roles()->syncWithoutDetaching([Rol::where('nombre','Administrador')->first()->id]);
  $editor=User::firstOrCreate(['email'=>'editor@petcare.test'],['name'=>'Editor PetCare','password'=>Hash::make('PetCare2026!')]); $editor->roles()->syncWithoutDetaching([Rol::where('nombre','Editor')->first()->id]);
  $cliente=User::firstOrCreate(['email'=>'cliente@petcare.test'],['name'=>'Cliente Demo','password'=>Hash::make('PetCare2026!')]); $cliente->roles()->syncWithoutDetaching([Rol::where('nombre','Cliente')->first()->id]);
  $cat=Categoria::firstOrCreate(['nombre'=>'Perros'],['descripcion'=>'Caninos en adopción']); Categoria::firstOrCreate(['nombre'=>'Gatos'],['descripcion'=>'Felinos en adopción']);
  Mascota::firstOrCreate(['nombre'=>'Luna'],['especie'=>'Perro','raza'=>'Mestiza','edad'=>2,'sexo'=>'Hembra','estado'=>'Disponible','descripcion'=>'Cariñosa y juguetona','categoria_id'=>$cat->id]);
  Empresa::firstOrCreate([],['nombre'=>'PetCare','descripcion'=>'Adopción responsable','correo'=>'contacto@petcare.test']);
 }
}
