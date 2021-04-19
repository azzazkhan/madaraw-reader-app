<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMangasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mangas', function (Blueprint $table) {
            $table->id();
            $table->string('title', 180);
            $table->string('slug', 100)->unique();
            // Likes      - Stored in pivot (Many-to-Many)
            // Categories - Stored in pivot (Many-to-Many)
            $table->string('description')->nullable();
            $table->string('summary')->nullable();
            $table->boolean('completed')->default(false);
            $table->string('thumbnail')->nullable();
            $table->unsignedBigInteger('posted_by');
            $table->unsignedBigInteger('author')->nullable(); // Original author
            $table->json('languages')->nullable();
            // TODO: Make sure to search, it is useful for storing child count in SQL?
            $table->unsignedInteger('chapters_count')->default(0);
            $table->bigInteger('views')->default(0);
            // Updates when new chapter is added/removed
            $table->timestamp('last_modified')->nullable();
            $table->timestamps(); // Handles created/updated at

            // Index for foreign keys
            $table->foreign('posted_by')->references('id')->on('users');
            $table->foreign('author')->references('id')->on('authors');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
