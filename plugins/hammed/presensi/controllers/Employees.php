<?php namespace Hammed\Presensi\Controllers;

use Backend\Classes\Controller;
use BackendMenu;

class Employees extends Controller
{
    public $implement = [
        \Backend\Behaviors\ListController::class,
        \Backend\Behaviors\FormController::class,
    ];

    public $listConfig = 'config_list.yaml';

    public $formConfig = 'config_form.yaml';

    public $requiredPermissions = ['hammed.presensi.manage_employees'];

    public function __construct()
    {
        parent::__construct();

        BackendMenu::setContext('Hammed.Presensi', 'presensi', 'employees');
    }
}
