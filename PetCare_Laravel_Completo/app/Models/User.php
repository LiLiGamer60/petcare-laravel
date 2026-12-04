<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
class User extends Authenticatable {
    use HasFactory, Notifiable;
    protected $fillable=['name','email','password'];
    protected $hidden=['password','remember_token'];
    protected function casts(): array { return ['email_verified_at'=>'datetime','password'=>'hashed']; }
    public function roles(): BelongsToMany { return $this->belongsToMany(Rol::class,'rol_usuario','user_id','rol_id'); }
    public function tieneRol(string $nombre): bool { return $this->roles()->where('nombre',$nombre)->exists(); }
}
