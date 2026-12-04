<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Mascota extends Model {
    protected $fillable=['nombre','especie','raza','edad','sexo','estado','descripcion','categoria_id'];
    public function categoria(){ return $this->belongsTo(Categoria::class); }
}
