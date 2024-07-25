<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocumentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id')->nullable();
            $table->string('primary_id')->nullable();
            $table->integer('view')->nullable();
            $table->integer('folder_id')->nullable();
            $table->json('resep_name')->nullable();
            $table->json('resep_email')->nullable();
            $table->string('document_name')->nullable();
            $table->json('draggable_inputs')->nullable();
            $table->json('signature')->nullable();
            $table->json('signatures')->nullable();
            $table->longText('chosen_file_image')->nullable();
            $table->text('message')->nullable();
            $table->string('status')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->softDeletes();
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
        Schema::dropIfExists('documents');
    }
}