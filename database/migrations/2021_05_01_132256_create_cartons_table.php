<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCartonsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cartons', function (Blueprint $table) {
            $table->id();
            
            $table->bigInteger('transportation_id')->unsigned()->index();
            $table->foreign('transportation_id')
                ->references('id')
                ->on('transportations')
                ->onDelete('cascade');

            // asal | optioanal if carton created oh the destination (type 2), will not has a from value
            $table->bigInteger('subdivision_id_from');

            // tujuan
            $table->bigInteger('subdivision_id')->unsigned()->index();
            $table->foreign('subdivision_id')
                ->references('id')
                ->on('subdivisions')
                ->onDelete('cascade');

            $table->string('name');
            $table->integer('type'); // 1 carton asal, 2 carton tujuan
            $table->date('date');
            $table->text('description')->nullable();
            $table->date('date_estimation')->nullable();
            $table->date('date_delivery')->nullable();
            $table->date('date_reached')->nullable();
            $table->date('date_ready')->nullable();
            $table->string('foto')->nullable();

            $table->timestamps();
        });

        Schema::create('carton_order', function (Blueprint $table) {
            $table->id();
            
            $table->bigInteger('order_id')->unsigned()->index();
            $table->foreign('order_id')
                ->references('id')
                ->on('orders')
                ->onDelete('cascade');

            $table->bigInteger('carton_id')->unsigned()->index();
            $table->foreign('carton_id')
                ->references('id')
                ->on('cartons')
                ->onDelete('cascade');

            $table->text('description')->nullable();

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
        Schema::dropIfExists('carton_order');
        Schema::dropIfExists('cartons');
    }
}
