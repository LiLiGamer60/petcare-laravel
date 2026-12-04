<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up():void { Schema::create('solicitudes',function(Blueprint $t){$t->id();$t->foreignId('user_id')->constrained()->cascadeOnDelete();$t->foreignId('mascota_id')->constrained()->cascadeOnDelete();$t->text('mensaje');$t->enum('estado',['Pendiente','Aprobada','Rechazada'])->default('Pendiente');$t->timestamps();}); } public function down():void{Schema::dropIfExists('solicitudes');}};
