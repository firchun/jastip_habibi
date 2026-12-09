<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePromosTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('promos')) {
            Schema::create('promos', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->text('description')->nullable();
                $table->enum('discount_type', ['percent', 'fixed'])->default('percent');
                $table->integer('discount_value');
                $table->integer('max_discount')->nullable();
                $table->float('min_weight')->default(0);
                $table->float('max_weight')->nullable();
                $table->tinyInteger('transportation_type')->nullable(); // null = semua, 1 = udara, 2 = laut
                $table->integer('quota')->nullable();
                $table->integer('used_count')->default(0);
                $table->date('start_date')->nullable();
                $table->date('end_date')->nullable();
                $table->boolean('is_active')->default(true);
                $table->boolean('show_on_public')->default(true);
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('promos');
    }
}
