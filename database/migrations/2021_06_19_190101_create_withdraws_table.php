<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWithdrawsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('withdraws', function (Blueprint $table) {
            $table->id();
            $table->string("itemcode");
            $table->string("itemname");
            $table->string("quantity");
            $table->string("model");
            $table->string("brand");
            $table->string("unit_price");
            $table->string("withdraw_user");
            $table->string("withdraw_department");
            $table->string("withdraw_representative");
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
        Schema::dropIfExists('withdraws');
    }
}
