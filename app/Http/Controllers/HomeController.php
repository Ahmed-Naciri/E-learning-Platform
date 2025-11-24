<?php

namespace App\Http\Controllers;
use App\Models\Formation;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    //HomePage
    function home(){
        $formations=Formation::all();
        return View('home',['formations'=> $formations]);
    }

      // Service Detail Page
      function service_detail(Request $request, $id){
        $service=Service::find($id);
        return View('servicedetail',['service'=>$service]);
    }
    function frontservice(){
        $services=Service::all();
        return View('frontService',['services'=> $services]);
    }

    function AboutUs(){
      
        return View('AboutUs');
    }

    
}
