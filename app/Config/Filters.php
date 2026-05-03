<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Filters\CSRF;

class Filters extends BaseConfig
{
    public $aliases = [
        'csrf' => CSRF::class,
    ];

    public $globals = [
        'before' => [
            'csrf' => ['except' => [
                'products/store',
                'products/update/*',
                'products/delete/*',
                'categories/store',
                'categories/update/*',
                'categories/delete/*',
                'sales/store'
            ]],
        ],
        'after' => [],
    ];

    public $methods = [];
    public $filters = [];
}