<?php

namespace Hammed\Presensi\Models;

use Winter\Storm\Database\Model;

/**
 * Attendance Model
 */
class Attendance extends Model
{
    use \Winter\Storm\Database\Traits\Validation;

    /**
     * @var string The database table used by the model.
     */
    public $table = 'hammed_presensi_attendances';

    /**
     * @var array Guarded fields
     */
    protected $guarded = ['*'];

    /**
     * @var array Fillable fields
     */
    protected $fillable = [];

    /**
     * @var array Validation rules for attributes
     */
    public $rules = [];

    /**
     * @var array Attributes to be cast to native types
     */
    protected $casts = [];

    /**
     * @var array Attributes to be cast to JSON
     */
    protected $jsonable = [];

    /**
     * @var array Attributes to be appended to the API representation of the model (ex. toArray())
     */
    protected $appends = [];

    /**
     * @var array Attributes to be removed from the API representation of the model (ex. toArray())
     */
    protected $hidden = [];

    /**
     * @var array Attributes to be cast to Argon (Carbon) instances
     */
    protected $dates = [
        'created_at',
        'updated_at',
    ];

    /**
     * @var array Relations
     */
    public $belongsTo = [
        'employee' => [Employee::class, 'key' => 'employee_id'],
    ];

    public static function timezone()
    {
        return 'Asia/Jakarta';
    }

    public static function now()
    {
        return now(static::timezone());
    }

    /**
     * Returns the attendance record for an employee on the current date.
     */
    public static function forEmployeeToday($employeeId)
    {
        return static::where('employee_id', $employeeId)
            ->where('date', static::now()->toDateString())
            ->first();
    }
}
