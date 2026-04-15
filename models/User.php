<?php namespace Livstag\PilotReadyApi\Models;

use Model;

/**
 * Model
 */
class User extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    use \October\Rain\Database\Traits\SoftDelete;
    
    use \October\Rain\Database\Traits\Hashable;

    protected $dates = ['deleted_at'];
    protected $hashable = ['password'];


    /**
     * @var string The database table used by the model.
     */
    public $table = 'livstag_pilotreadyapi_users';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];
}
