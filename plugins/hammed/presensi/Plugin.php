<?php

namespace Hammed\Presensi;

use Backend\Facades\Backend;
use Backend\Models\UserRole;
use Config;
use System\Classes\PluginBase;

/**
 * presensi Plugin Information File
 */
class Plugin extends PluginBase
{
    /**
     * Returns information about this plugin.
     */
    public function pluginDetails(): array
    {
        return [
            'name'        => 'hammed.presensi::lang.plugin.name',
            'description' => 'hammed.presensi::lang.plugin.description',
            'author'      => 'Hammed',
            'icon'        => 'icon-leaf'
        ];
    }

    /**
     * Register method, called when the plugin is first registered.
     */
    public function register(): void
    {
    }

    /**
     * Boot method, called right before the request route.
     */
    public function boot(): void
    {
        Config::set('winter.user::allowRegistration', false);
    }

    /**
     * Registers any frontend components implemented in this plugin.
     */
    public function registerComponents(): array
    {
        return [
            \Hammed\Presensi\Components\Presensi::class => 'presensi',
        ];
    }

    /**
     * Registers any backend permissions used by this plugin.
     */
    public function registerPermissions(): array
    {
        return [
            'hammed.presensi.manage_employees' => [
                'tab' => 'hammed.presensi::lang.plugin.name',
                'label' => 'hammed.presensi::lang.permissions.manage_employees',
                'roles' => [UserRole::CODE_DEVELOPER, UserRole::CODE_PUBLISHER],
            ],
        ];
    }

    /**
     * Registers backend navigation items for this plugin.
     */
    public function registerNavigation(): array
    {
        return [
            'presensi' => [
                'label'       => 'hammed.presensi::lang.navigation.presensi',
                'url'         => Backend::url('hammed/presensi/employees'),
                'icon'        => 'icon-user',
                'permissions' => ['hammed.presensi.*'],
                'order'       => 500,
                'sideMenu'    => [
                    'employees' => [
                        'label'       => 'hammed.presensi::lang.navigation.employees',
                        'url'         => Backend::url('hammed/presensi/employees'),
                        'icon'        => 'icon-users',
                        'permissions' => ['hammed.presensi.manage_employees'],
                    ],
                ],
            ],
        ];
    }
}
