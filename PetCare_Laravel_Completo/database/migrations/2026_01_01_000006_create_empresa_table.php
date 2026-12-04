<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up():void { Schema::create('empresa',function(Blueprint $t){$t->id();$t->string('nombre');$t->text('descripcion')->nullable();$t->string('correo')->nullable();$t->string('telefono')->nullable();$t->string('direccion')->nullable();$t->string('logo')->nullable();$t->timestamps();}); } public function down():void{Schema::dropIfExists('empresa');}};
