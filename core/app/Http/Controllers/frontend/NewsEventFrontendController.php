<?php

namespace App\Http\Controllers\frontend;
use App\Http\Controllers\Controller;
use App\Models\NewsEvents;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Http\Request;

class NewsEventFrontendController extends Controller
{


    public function newsEvents()
    {
        $events = NewsEvents::with('images')->latest()->paginate(10);
        return view('frontend.modules.news_events.news_event_list', compact('events'));
    }

    public function newsEventDetails($encryptedId)
        {
            $id = Crypt::decrypt($encryptedId);
            $event = NewsEvents::with('images')->findOrFail($id);

            return view('frontend.modules.news_events.news_event_details', compact('event'));
        }

}
