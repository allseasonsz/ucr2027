<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {
    Schema::create('staff',function($t){$t->id();$t->string('email')->unique();$t->string('password');});
    Schema::create('places',function($t){$t->id();$t->string('name')->unique();});
    Schema::create('trips',function($t){
        $t->id();$t->string('type');$t->foreignId('pickup')->constrained('places');
        $t->foreignId('dropoff')->constrained('places');$t->string('name');$t->boolean('active');
    });
    Schema::create('cars',function($t){
        $t->id();$t->string('name');$t->string('photo')->nullable();$t->integer('seats');$t->integer('units');$t->boolean('active');
    });
    Schema::create('rates',function($t){
        $t->id();$t->foreignId('car')->constrained('cars');$t->foreignId('trip')->constrained('trips');
        $t->date('starts');$t->date('ends');$t->string('season');$t->integer('daily');$t->boolean('active');
    });
    Schema::create('bookings',function($t){
        $t->id();$t->string('reference')->unique();$t->foreignId('car')->constrained('cars');$t->foreignId('trip')->constrained('trips');
        $t->date('starts');$t->date('ends');$t->integer('guests');$t->string('customer');$t->string('phone');$t->string('email');
        $t->text('snapshot');$t->integer('total');$t->string('status');$t->timestamps();$t->index(['car','starts','ends']);
    });
 }
 public function down():void {foreach(['bookings','rates','cars','trips','places','staff'] as $table)Schema::dropIfExists($table);}
};
