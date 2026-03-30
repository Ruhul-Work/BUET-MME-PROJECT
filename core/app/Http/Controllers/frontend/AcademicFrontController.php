<?php

namespace App\Http\Controllers\frontend;
use App\Http\Controllers\Controller;
use App\Models\Academic;
use App\Models\AcademicCategory;
use App\Models\Course;
use Illuminate\Http\Request;

class AcademicFrontController extends Controller
{

public function category($slug)
{
    $category = AcademicCategory::with(['academics' => function ($q) {
            $q->orderBy('name');
        }])
        ->where('slug', $slug)
        ->firstOrFail();

         $quickCats = AcademicCategory::select('id','slug', 'title')
        ->orderBy('title')
        ->get();

    return view('frontend.modules.academic.category', compact('category','quickCats'));
}


public function show($slug)
{
    $academic = Academic::with('category')
        ->where('slug', $slug)
        ->firstOrFail();
  $quickacademics = Academic::select('id','slug', 'name')
        ->orderBy('name')
        ->get();
    return view('frontend.modules.academic.show', compact('academic','quickacademics'));
}

}

