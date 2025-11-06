<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('book_customer', function (Blueprint $table) {
            $table->foreignId('customer_id')->constrained(); // $table->foreignId('categories_id')->constrained('categories' , 'id');
            $table->char('book_ISBN', 13);
            $table->foreign('book_ISBN')->on('books')->references('ISBN');
            $table->primary(['customer_id','book_ISBN']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('book_customer');
    }
};
