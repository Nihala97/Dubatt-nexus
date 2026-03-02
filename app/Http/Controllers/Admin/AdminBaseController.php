<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class AdminBaseController extends Controller
{
    public function __construct()
    {
    // Constructor kept empty because middleware is applied in routes/web.php
    // This prevents "Cannot call constructor" errors in child classes.
    }
}