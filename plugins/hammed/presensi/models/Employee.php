<?php

namespace Hammed\Presensi\Models;

use Winter\Storm\Database\Model;
use Winter\Storm\Exception\ValidationException;
use Winter\User\Facades\Auth;
use Winter\User\Models\User;

/**
 * Employee Model
 */
class Employee extends Model
{
    use \Winter\Storm\Database\Traits\Validation;

    /**
     * @var string The database table used by the model.
     */
    public $table = 'hammed_presensi_employees';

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
    public $rules = [
        'nip' => 'required|max:50|unique:hammed_presensi_employees,nip',
        'nama' => 'required|max:255',
        'jabatan' => 'required|max:255',
        'email' => 'required|email|max:255',
        'password' => 'required:create|nullable|min:8',
    ];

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
        'user' => [User::class, 'key' => 'user_id'],
    ];

    public $hasMany = [
        'attendances' => [Attendance::class, 'key' => 'employee_id'],
    ];

    public function beforeCreate()
    {
        $password = $this->password;

        $user = Auth::register([
            'name' => $this->nama,
            'email' => $this->email,
            'username' => $this->nip,
            'password' => $password,
            'password_confirmation' => $password,
        ], true, false);

        $this->user_id = $user->id;

        unset($this->attributes['password']);
    }

    public function beforeUpdate()
    {
        $password = $this->password;
        $user = $this->user;

        if (!$user) {
            if (!$password) {
                throw new ValidationException([
                    'password' => 'Password wajib diisi untuk membuat akun pegawai.',
                ]);
            }

            $user = Auth::register([
                'name' => $this->nama,
                'email' => $this->email,
                'username' => $this->nip,
                'password' => $password,
                'password_confirmation' => $password,
            ], true, false);

            $this->user_id = $user->id;
        } else {
            $user->name = $this->nama;
            $user->email = $this->email;
            $user->username = $this->nip;

            if ($password) {
                $user->password = $password;
                $user->password_confirmation = $password;
            }

            $user->save();
        }

        unset($this->attributes['password']);
    }

    public function beforeDelete()
    {
        Attendance::where('employee_id', $this->id)->delete();

        if ($user = $this->user) {
            $user->forceDelete();
        }
    }
}
