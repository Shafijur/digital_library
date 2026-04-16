<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IndexController extends Controller
{
    public function index(){


        $logo =DB::table("logo")->first();


        return view('index', [
    'logo'  => $logo,
]);

    }


}
