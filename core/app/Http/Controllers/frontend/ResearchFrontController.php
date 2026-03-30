<?php

namespace App\Http\Controllers\frontend;
use App\Http\Controllers\Controller;
use App\Models\ResearchPage;
use App\Models\ResearchProject;

use Illuminate\Http\Request;

class ResearchFrontController extends Controller
{
    public function researchPage(string $slug)
    {


         $research = ResearchProject::with('images')
        ->where('slug', $slug)
        ->firstOrFail();

           // 👉 ALL researches for sidebar
        $quickResearches = ResearchProject::select('id', 'title', 'slug')
        ->orderBy('title')
        ->get();

         $quickCustomResearches = ResearchPage::select('id', 'menu_title', 'slug')
        ->orderBy('menu_title')
        ->where('status', 1)
        ->get();

        return view('frontend.modules.research.research_page', compact('research', 'quickResearches', 'quickCustomResearches'));
    }

        public function researchCustomPage(string $slug)
        {
            $research_page = ResearchPage::where('slug', $slug)
                ->where('status', 1)
                ->firstOrFail();
        // 👉 ALL researches for sidebar
        $quickResearches = ResearchProject::select('id', 'title', 'slug')
        ->orderBy('title')
        ->get();

         $quickCustomResearches = ResearchPage::select('id', 'menu_title', 'slug')
        ->orderBy('menu_title')
        ->where('status', 1)
        ->get();

            return view('frontend.modules.research.custom_page', compact('research_page', 'quickResearches', 'quickCustomResearches'));
        }




}
