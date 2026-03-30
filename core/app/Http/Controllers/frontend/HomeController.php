<?php

namespace App\Http\Controllers\frontend;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Partner;
use App\Models\Banner;
use App\Models\Notice;
use App\Models\NoticeCategory;
use App\Models\Gallery;
use App\Models\NewsEvents;

class HomeController extends Controller
{
    public function index()
    {

        $galleries = Gallery::with('images')->latest()->take(10)->get();
        $events = NewsEvents::with('images')->latest()->take(3)->get();
        $partners = Partner::all();
        $banners = Banner::latest()->take(3)->get();
        $notices = Notice::latest()->take(10)->get();

        $notice_categories = NoticeCategory::with(['notice' => function($q) {
        $q->latest()->take(10);
    }])->get();

        return view('frontend.modules.home.index', compact('banners','notices','notice_categories','partners', 'galleries', 'events'));
    }

    public function about()
    {
        return view('frontend.modules.about.about');
    }

    public function history()
    {
        return view('frontend.modules.about.history');
    }
    public function career()
    {
        return view('frontend.modules.about.career');
    }
    public function contact()
    {

            $a = rand(5, 15);
    $b = rand(2, 9);
    $c = rand(1, 6);

    $operators = ['+', '-', '*'];
    $op1 = $operators[array_rand($operators)];
    $op2 = $operators[array_rand($operators)];

    // First calculation
    $first = match ($op1) {
        '+' => $a + $b,
        '-' => $a - $b,
        '*' => $a * $b,
    };

    // Final answer
    $answer = match ($op2) {
        '+' => $first + $c,
        '-' => $first - $c,
        '*' => $first * $c,
    };

    session(['captcha_answer' => $answer]);
        return view('frontend.modules.about.contact', compact('a', 'b', 'c', 'op1', 'op2'));
    }
    public function why_mme()
    {
        return view('frontend.modules.about.why_mme');
    }

    public function prospectiveStudent()
    {
        return view('frontend.modules.about.prospective_student');
    }

    public function faqs()
    {
        return view('frontend.modules.about.faq');
    }


}
