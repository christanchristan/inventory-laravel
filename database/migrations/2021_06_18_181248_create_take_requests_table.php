<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTakeRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('take_requests', function (Blueprint $table) {
            $table->id();
            $table->string("itemtype");
            $table->string("quantity");
            $table->string("model");
            $table->string("brand");
            $table->string("sender");
            $table->string("reciever");
            $table->string("department");
            $table->string("status");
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
        Schema::dropIfExists('take_requests');
    }
}
