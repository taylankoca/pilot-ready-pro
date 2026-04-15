<?php namespace Livstag\PilotReadyApi\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateLivstagPilotreadyapiAttempts extends Migration
{
    public function up()
    {
        Schema::create('livstag_pilotreadyapi_attempts', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('user_id')->nullable();
            $table->integer('exam_id')->nullable();
            $table->integer('correct_count')->nullable();
            $table->integer('wrong_count')->nullable();
            $table->integer('unanswered_count')->nullable();
            $table->integer('total_questions')->nullable();
            $table->integer('score')->nullable();
            $table->boolean('passed')->nullable();
            $table->dateTime('started_at')->nullable();
            $table->dateTime('finished_at')->nullable();
            $table->text('questions')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('livstag_pilotreadyapi_attempts');
    }
}