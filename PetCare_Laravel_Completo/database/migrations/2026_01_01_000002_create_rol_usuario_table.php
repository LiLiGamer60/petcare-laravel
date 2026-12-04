<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up():void { Schema::create('rol_usuario',function(Blueprint $t){$t->id();$t->foreignId('user_id')->constrained()->cascadeOnDelete();$t->foreignId('rol_id')->constrained('rol')->cascadeOnDelete();$t->timestamps();$t->unique(['user_id','rol_id']);}); } public function down():void{Schema::dropIfExists('rol_usuario');}};
