<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMangasMetaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mangas_meta', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('manga_id');
            $table->string('meta_key');
            $table->json('meta_value')->nullable();
            $table->timestamps(); // Handles created/updated at

            // Index for foreign keys
            $table->foreign('manga_id')->references('id')->on('mangas');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mangas_meta');
    }
}
