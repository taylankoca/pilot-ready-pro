<?php namespace Livstag\PilotReadyApi\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableAddQuestionsToLivstagPilotreadyapiAttempts extends Migration
{
    public function up()
    {
        Schema::table('livstag_pilotreadyapi_attempts', function($table)
        {
            $table->text('questions')->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('livstag_pilotreadyapi_attempts', function($table)
        {
            $table->dropColumn('questions');
        });
    }
}
