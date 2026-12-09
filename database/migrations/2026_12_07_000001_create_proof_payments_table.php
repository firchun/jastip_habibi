<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProofPaymentsTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('proof_payments')) {
            Schema::create('proof_payments', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('customer_id')->nullable()->index();
                $table->unsignedBigInteger('order_id')->nullable()->index();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('foto')->nullable();
                $table->string('foto_url')->nullable();
                $table->string('bank')->nullable();
                $table->tinyInteger('is_verified')->default(0);
                $table->integer('point')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('proof_payments');
    }
}
