
<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Odoo API Connection
    |--------------------------------------------------------------------------
    */

    'base_url' => env('ODOO_API_BASE_URL'),

    'api_key' => env('ODOO_API_KEY'),

    'timeout' => (int) env('ODOO_API_TIMEOUT', 30),

];


