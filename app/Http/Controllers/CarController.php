<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CarController extends Controller
{
    //

    public function index(){
        return"This is From Car Controller";
    }
    public function new(){
        return"This is form Group Routes";
    }
}
