<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('film_id');
            $table->tinyInteger('rating')->unsigned()->nullable(); // 1-10
            $table->text('comment')->nullable();
            $table->timestamps();
            $table->unique(['user_id','film_id']);
        });
    }
    public function down() { Schema::dropIfExists('reviews'); }
};
