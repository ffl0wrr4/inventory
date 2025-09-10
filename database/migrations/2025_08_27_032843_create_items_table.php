<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateItemsTable extends Migration
{
    public function up()
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            
            // relasi ke category
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            
            // relasi ke supplier
            $table->foreignId('supplier_id')->constrained()->onDelete('cascade');
            
            $table->integer('stock')->default(0);
            $table->decimal('price', 12, 2);
            $table->text('description')->nullable();
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('items');
    }
}
