<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        Schema::create('statuses', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->text('description')->nullable();

            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->bigInteger('customer_id')->unsigned()->index();
            $table->foreign('customer_id')
                ->references('id')
                ->on('customers')
                ->onDelete('cascade');

            $table->bigInteger('subdivision_id_from')->unsigned()->index();
            $table->foreign('subdivision_id_from')
                ->references('id')
                ->on('subdivisions')
                ->onDelete('cascade');

            $table->bigInteger('subdivision_id')->unsigned()->index();
            $table->foreign('subdivision_id')
                ->references('id')
                ->on('subdivisions')
                ->onDelete('cascade');

            $table->bigInteger('user_id')->unsigned()->index();
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');

            $table->string('no_resi')->nullable();
            $table->integer('price')->nullable(); // dari database, sudah ada list nya
            
            $table->float('weight_item')->nullable();
            
            $table->integer('weight_volume_length')->nullable();
            $table->integer('weight_volume_breadth')->nullable();
            $table->integer('weight_volume_height')->nullable();
            $table->float('weight_volume')->nullable();

            $table->integer('weight')->nullable(); // 1 item, 2 volume, 3 unit

            $table->integer('postal_fee')->nullable(); // price * weight

            /*
            $table->integer('cod_fee')->nullable();
            $table->integer('packing_fee')->nullable();
            $table->integer('pick_up_fee')->nullable();
            $table->integer('other_fee')->nullable();
            */
            
            $table->integer('total_fee')->nullable();

            $table->date('date');
            $table->integer('transportation_type'); // 1 Udara, 2 Laut, 3 Darat
            $table->text('description')->nullable();
            $table->boolean('is_send_bill')->nullable()->default(false);
            $table->text('info')->nullable();

            $table->timestamps();
        });


        Schema::create('order_status', function (Blueprint $table) {
            $table->id();

            $table->bigInteger('user_id')->unsigned()->index();
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');

            $table->bigInteger('order_id')->unsigned()->index();
            $table->foreign('order_id')
                ->references('id')
                ->on('orders')
                ->onDelete('cascade');

            $table->bigInteger('status_id')->unsigned()->index();
            $table->foreign('status_id')
                ->references('id')
                ->on('statuses')
                ->onDelete('cascade');

            $table->date('date');
            $table->text('description')->nullable();
            $table->string('foto')->nullable();
            $table->string('foto2')->nullable();

            $table->timestamps();
        });






        Schema::create('fees', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->boolean('default')->nullable();

            $table->timestamps();
        });


        Schema::create('fee_order', function (Blueprint $table) {
            $table->id();

            $table->bigInteger('order_id')->unsigned()->index();
            $table->foreign('order_id')
                ->references('id')
                ->on('orders')
                ->onDelete('cascade');

            $table->bigInteger('fee_id')->unsigned()->index();
            $table->foreign('fee_id')
                ->references('id')
                ->on('fees')
                ->onDelete('cascade');

            $table->integer('fee')->nullable();

            $table->timestamps();
        });

        Schema::create('order_fotos', function (Blueprint $table) {
            $table->id();

            $table->bigInteger('order_id')->unsigned()->index();
            $table->foreign('order_id')
                ->references('id')
                ->on('orders')
                ->onDelete('cascade');
            $table->string('foto');

            $table->timestamps();
        });

        Schema::create('order_proof_payments', function (Blueprint $table) {
            $table->id();

            $table->bigInteger('order_id')->unsigned()->index();
            $table->foreign('order_id')
                ->references('id')
                ->on('orders')
                ->onDelete('cascade');
            $table->string('foto');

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
        Schema::dropIfExists('order_proof_payments');
        Schema::dropIfExists('order_fotos');
        Schema::dropIfExists('fee_order');
        Schema::dropIfExists('fees');
        Schema::dropIfExists('order_status');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('statuses');
    }
}
