<?php

namespace App\Http\Controllers\frontend;
use App\Http\Controllers\Controller;
use App\Models\Notice;
use App\Models\NoticeCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class NoticeBoardController extends Controller
{


    public function noticeBoard(Request $request)
    {

        $categoryId = $request->query('category'); // ?category=3

    $notice_categories = NoticeCategory::withCount('notice')->get();

    $query = Notice::query()->orderByDesc('notice_date');

    if ($categoryId) {
        $query->where('notice_category_id', $categoryId);
    }

    // pagination optional — বা ->get() ব্যবহার করতে পারেন
    $notices = $query->paginate(10)->appends($request->query());

    return view('frontend.modules.notice.notice_list', compact('notice_categories', 'notices', 'categoryId'));
    }


    public function noticeDetails($encryptedId)
    {

             $id = Crypt::decrypt($encryptedId);
             $notice = Notice::findOrFail($id);

            $notice_categories = NoticeCategory::withCount('notice')->get();
            

        return view('frontend.modules.notice.notice_details', compact('notice', 'notice_categories'));
    }
}
