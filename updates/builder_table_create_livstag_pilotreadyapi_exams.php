<?php namespace Livstag\PilotReadyApi\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateLivstagPilotreadyapiExams extends Migration
{
    public function up()
    {
        Schema::create('livstag_pilotreadyapi_exams', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('title')->nullable();
            $table->integer('score')->nullable();
            $table->text('data')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('livstag_pilotreadyapi_exams');
    }
}
