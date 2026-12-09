<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('author');
            $table->string('kind')->default('buku');
            $table->string('category')->nullable();
            $table->string('field')->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->unsignedInteger('price')->nullable();
            $table->unsignedInteger('old_price')->nullable();
            $table->string('isbn')->nullable();
            $table->text('synopsis')->nullable();
            $table->string('cover_variant')->default('cover--navy');
            $table->string('cover_image')->nullable();
            $table->string('note')->nullable();
            $table->unsignedInteger('position')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
