<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use HumanIncubator\ErrorLog\ErrorLog;

class TestPackageController extends Controller
{
    public function index() {
        return ErrorLog::log('this is a test from package');
    }
}
