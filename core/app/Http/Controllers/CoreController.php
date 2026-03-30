<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Faculty;
use App\Models\Lab;
use App\Models\Partner;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CoreController extends Controller
{
     public function home()
     {
            // Handle the request and return a view
            $data = [
                    'totalFaculty' => Faculty::count(),
                    'totalStaff'   => Staff::count(),
                    'totalPartners'=> Partner::count(),
                    'totalLabs'    => Lab::count(),
                ];


              $banners = Banner::latest()->take(3)->get();


        $partnersByCountry = Partner::whereNotNull('country')
    ->orderBy('country')
    ->get()
    ->groupBy('country');

    $totalCountryPartners = $partnersByCountry->sum(function ($p) {
    return $p->count();
});


         return view('backend.modules.dashboard.home', compact('banners','data','partnersByCountry','totalCountryPartners'));
     }
     public function home2()
     {
            // Handle the request and return a view
         return view('backend.modules.dashboard.home2');
     }
}

