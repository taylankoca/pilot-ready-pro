<?php namespace Livstag\PilotReadyApi\Models;

use Model;
use Livstag\PilotReadyApi\Models\Exam;
use Livstag\PilotReadyApi\Models\User;

/**
 * Model
 */
class Attempt extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    use \October\Rain\Database\Traits\SoftDelete;

    protected $dates = ['deleted_at'];
    protected $jsonable = ['questions'];


    /**
     * @var string The database table used by the model.
     */
    public $table = 'livstag_pilotreadyapi_attempts';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    /**
     * @var array Model relationships
     */
    public $belongsTo = [
        'user' => [User::class, 'key' => 'user_id'],
        'exam' => [Exam::class, 'key' => 'exam_id'],
    ];
}
