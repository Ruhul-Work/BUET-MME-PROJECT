<?php

namespace App\Http\Controllers\frontend;
use App\Http\Controllers\Controller;
use App\Models\Lab;
use Illuminate\Http\Request;

class LabratoryController extends Controller
{


  public function labPage($id)
{
    $labs = Lab::with('labImages')
        ->where('id', $id)
        ->firstOrFail();

    $quickLabs = Lab::select('id', 'name')
        ->orderBy('name')
        ->get();

    return view('frontend.modules.lab.lab', compact('labs', 'quickLabs'));
}

}


