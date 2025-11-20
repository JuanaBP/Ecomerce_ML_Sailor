<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('egresos', function (Blueprint $table) {
          $table->id();
          $table->foreignId('producto_id')->constrained('productos')->onDelete('cascade');
          $table->integer('cantidad');
          $table->decimal('precio_venta', 10, 2);
          $table->decimal('total_venta', 10, 2);
          $table->foreignId('pedido_id')->constrained('pedidos')->onDelete('cascade')->nullable();
          $table->date('fecha_egreso');
          $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('egresos');
    }
};