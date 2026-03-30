<?php

namespace App\Http\Controllers\frontend;
use App\Http\Controllers\Controller;
use App\Models\IndustryService;

use Illuminate\Http\Request;

class IndustryController extends Controller
{


 public function indutryService(string $slug)
{
    $industry = IndustryService::where('slug', $slug)->firstOrFail();

      $quickindustry = IndustryService::select('slug', 'title')
        ->orderBy('title')
        ->get();

    return view('frontend.modules.industry-service.industry', compact('industry','quickindustry'));
}




}
