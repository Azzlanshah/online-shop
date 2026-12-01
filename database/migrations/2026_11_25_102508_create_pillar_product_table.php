<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pillar_product', function (Blueprint $table) {
            $table->uuid('pillar_id');
            $table->uuid('product_id');

            $table->foreign('pillar_id')
                ->references('id')
                ->on('pillars')
                ->cascadeOnDelete();

            $table->foreign('product_id')
                ->references('id')
                ->on('products')
                ->cascadeOnDelete();

            $table->unique(['pillar_id', 'product_id']);

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pillar_product');
    }
};