<?php
namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Notice;
use App\Models\NoticeCategory;
use Illuminate\Http\Request;

class NoticeController extends Controller
{
    public function index()
    {
        return view('backend.modules.notices.index');
    }

    public function listAjax(Request $request)
    {
        $columns   = ['id', 'title', 'description','notice_category_id','notice_date','notice_type','file_link','created_at'];
        $draw      = (int) $request->input('draw', 0);
        $start     = (int) $request->input('start', 0);
        $length    = (int) $request->input('length', 10);
        $orderIdx  = (int) $request->input('order.0.column', 0);
        $orderDir  = strtolower($request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $searchVal = trim((string) $request->input('search.value', ''));

        $base = Notice::query()->select( ['id', 'title', 'description','notice_category_id','notice_type','notice_date','file_link','created_at']);
        $total = (clone $base)->count();

        if ($searchVal !== '') {
            $base->where(function ($q) use ($searchVal) {
                $q->where('title', 'like', "%{$searchVal}%")
                 ;
            });
        }

        $filtered = (clone $base)->count();

        $orderCol = $columns[$orderIdx] ?? 'id';

        $rows = $base->orderBy($orderCol, $orderDir)
            ->skip($start)->take($length)->get();

        $data = [];
        foreach ($rows as $notice) {

            $nameCol = '<strong>' . e($notice->title) . '</strong>';

            // $imageCol = '—';
            // if ($notice->image) {

            //     $imageUrl = image($notice->image);
            //     $imageCol = '<img src="' . $imageUrl . '" alt="' . e($notice->name) . '" class="w-50-px h-50-px rounded-circle object-fit-cover">';
            // }

            $actions = '<div class="d-inline-flex justify-content-end gap-1 w-100">
            <a href="'.route('notice.edit', $notice->id).'"
               class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
               bg-success-focus text-success-main "
               data-size="lg"
               data-onsuccess="noticeIndex.onSaved"
               title="Edit">
               <iconify-icon icon="lucide:edit"></iconify-icon>
            </a>

            <a href="#"
               class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
               bg-danger-focus text-danger-main btn-notice-delete"
               data-id="' . $notice->id . '"
               data-url="' . route('notice.destroy', $notice->id) . '"
               title="Delete">
               <iconify-icon icon="mdi:delete"></iconify-icon>
            </a>
        </div>';
        $file_link = '<a href="'.filePath($notice->file_link).'" class="text-primary">Notice File</a>';
        $type = $notice->notice_type;

$colorClass = match ($type) {
    'normal'    => 'btn-outline-primary',
    'important' => 'btn-outline-warning',
    'urgent'    => 'btn-outline-danger',
    default     => 'btn-outline-primary',
};

$notice_type = '<button class="btn btn-sm rounded-2 ' . $colorClass . '">'
                . ucwords($type) .
               '</button>';

            $data[] = [
                $notice->id,
                $nameCol,
                $notice->description,
                $notice->noticeCategory->name,
                $notice_type,
                $notice->notice_date,
                $file_link,
                $actions,
            ];
        }

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data'            => $data,
        ]);
    }

    public function create()
    {
        $categories = NoticeCategory::all();
        return view('backend.modules.notices.create', compact('categories'));
    }

    public function store(Request $request)
    {
        // dd($request->all());

        $validated = $request->validate([
            'title'        => 'required|string',
            'description' => 'required|string',
            'notice_category_id'  => 'required|integer',
            'notice_type' => 'required|string|in:normal,important,urgent',
            'notice_date' => 'required|date',
            'notice_file' => 'required|mimes:pdf,docx|max:2048'

        ]);

        $file_path = storeFile($request->file('notice_file'), 'notice/files');

        $data = [
            'title'        => ucwords($validated['title']) ,
            'notice_category_id' => $validated['notice_category_id'],
            'description' => $validated['description'],
            'notice_date' => $validated['notice_date'],
            'notice_type' => $validated['notice_type'],
            'file_link' => $file_path,

        ];

        // Create Notice
        $notice = Notice::create($data);

        return response()->json([
            'status' => 'success',
            'msg'    => 'Notice created successfully.',
            'data'   => $notice,
        ], 201);
    }

    public function edit(Request $request, Notice $notice)
    {


        return view('backend.modules.notices.edit', compact('notice'));
    }



    public function update(Request $request, Notice $notice)
    {

        $validated = $request->validate([
            'title'        => 'required|string',
            'notice_category_id'  => 'required|integer',
            'description' => 'required|string',
            'notice_type' => 'required|string|in:normal,important,urgent',
            'notice_date'  => 'required',
            'notice_file'  => 'nullable|mimes:pdf,docx|max:2048',

        ]);

         $data = [
            'title'        => $validated['title'],
            'notice_category_id' => $validated['notice_category_id'],
            'description' => $validated['description'],
            'notice_type' => $validated['notice_type'],
            'notice_date' => $validated['notice_date'],


        ];

        if($request->has('notice_file')){

            $file_path = storeFile($request->file('notice_file'), 'notice/files');
            $data['file_link'] = $file_path;

            if(!empty($notice->file_link) && file_exists(($notice->file_link) )){
            unlink(($notice->file_link));

          }
        }





        $notice->update($data);

        return response()->json([
            'status' => 'success',
            'msg'    => 'Notice updated successfully.',
            'data'   => $notice,
        ], 200);
    }

    public function destroy(Request $request, Notice $notice)
    {
        // delete file
        if (!empty($notice->notice_file) && file_exists(public_path($notice->notice_file))) {
            unlink(public_path($notice->notice_file));
        }

        $notice->delete();

        if ($request->ajax()) {
            return response()->json([
                'status'  => 'success',
                'msg'     => 'Notice deleted successfully.',
                'data_id' => $notice->id,
            ]);
        }

        return redirect()->route('notice.index')->with('success', 'Notice deleted.');
    }

     public function select2(Request $r)
    {

        $q = trim($r->input('q', ''));
        $type = $r->type;
        $base = Notice::query();


        if ($q !== '') {
            $base->where(function ($x) use ($q) {
                $x->where('name', 'like', "%{$q}%");
            });
        }

        $items = $base->orderBy('id','desc')
            ->limit(20)->get(['id', 'name']);


        return response()->json([
            'results' => $items->map(fn($t) => [
                'id'   => $t->id,
                'text' => $t->name
            ])
        ]);
    }

}
