<?php namespace Livstag\PilotReadyApi\Models;

use Model;

/**
 * Model
 */
class Exam extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    use \October\Rain\Database\Traits\SoftDelete;

    protected $dates = ['deleted_at'];
    protected $jsonable = ['data'];


    /**
     * @var string The database table used by the model.
     */
    public $table = 'livstag_pilotreadyapi_exams';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];
}
