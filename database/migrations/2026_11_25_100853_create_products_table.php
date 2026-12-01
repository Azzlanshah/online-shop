<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name', 150);
            $table->string('slug', 170);
            $table->text('description')->nullable();
            $table->integer('price')->unsigned()->default(0);
            $table->string('image', 255);
            $table->integer('stock')->default(0);
            $table->boolean('is_active')->default(1);
            $table->boolean('is_trending')->default(0);
            $table->boolean('is_best_seller')->default(0);
            $table->boolean('is_featured')->default(0);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down()
    {
        Schema::dropIfExists('products');
    }
}