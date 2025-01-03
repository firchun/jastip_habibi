<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubdivisionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('subdivisions', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->text('address')->nullable();

            $table->timestamps();
        });

        Schema::create('subdivision_prices', function (Blueprint $table) {
            $table->id();

            $table->bigInteger('subdivision_id')->unsigned()->index();
            $table->foreign('subdivision_id')
                ->references('id')
                ->on('subdivisions')
                ->onDelete('cascade');

            $table->bigInteger('subdivision_id_to')->unsigned()->index();
            $table->foreign('subdivision_id_to')
                ->references('id')
                ->on('subdivisions')
                ->onDelete('cascade');

            $table->integer('type'); // 1 Udara, 2 Laut, 3 Darat
            $table->integer('price')->nullable();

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
        Schema::dropIfExists('subdivision_prices');
        Schema::dropIfExists('subdivisions');
    }
}
