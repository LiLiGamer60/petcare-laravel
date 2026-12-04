<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Solicitud extends Model {
    protected $table='solicitudes';
    protected $fillable=['user_id','mascota_id','mensaje','estado'];
    public function usuario(){ return $this->belongsTo(User::class,'user_id'); }
    public function mascota(){ return $this->belongsTo(Mascota::class); }
}
