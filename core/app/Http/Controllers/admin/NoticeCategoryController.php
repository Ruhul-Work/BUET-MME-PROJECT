<?php
namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\NoticeCategory;
use Illuminate\Http\Request;

class NoticeCategoryController extends Controller
{
    public function index()
    {
        return view('backend.modules.notice_categories.index');
    }

    public function listAjax(Request $request)
    {
        $columns   = ['id', 'name', 'description', 'created_at'];
        $draw      = (int) $request->input('draw', 0);
        $start     = (int) $request->input('start', 0);
        $length    = (int) $request->input('length', 10);
        $orderIdx  = (int) $request->input('order.0.column', 0);
        $orderDir  = strtolower($request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $searchVal = trim((string) $request->input('search.value', ''));

        $base = NoticeCategory::query()->select( ['id', 'name', 'description', 'created_at']);
        $total = (clone $base)->count();

        if ($searchVal !== '') {
            $base->where(function ($q) use ($searchVal) {
                $q->where('name', 'like', "%{$searchVal}%")
                 ;
            });
        }

        $filtered = (clone $base)->count();

        $orderCol = $columns[$orderIdx] ?? 'id';

        $rows = $base->orderBy($orderCol, $orderDir)
            ->skip($start)->take($length)->get();

        $data = [];
        foreach ($rows as $NoticeCategory) {

            $nameCol = '<strong>' . e($NoticeCategory->name) . '</strong>';

            $imageCol = '—';
            if ($NoticeCategory->image) {

                $imageUrl = image($NoticeCategory->image);
                $imageCol = '<img src="' . $imageUrl . '" alt="' . e($NoticeCategory->name) . '" class="w-50-px h-50-px rounded-circle object-fit-cover">';
            }

            $actions = '<div class="d-inline-flex justify-content-end gap-1 w-100">
            <a href="#"
               class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
               bg-success-focus text-success-main AjaxModal"
               data-ajax-modal="' . route('noticeCategory.editModal', $NoticeCategory->id) . '"
               data-size="lg"
               data-onsuccess="noticeCategory.onSaved"
               title="Edit">
               <iconify-icon icon="lucide:edit"></iconify-icon>
            </a>

            <a href="#"
               class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
               bg-danger-focus text-danger-main btn-noticeCategory-delete"
               data-id="' . $NoticeCategory->id . '"
               data-url="' . route('noticeCategory.destroy', $NoticeCategory->id) . '"
               title="Delete">
               <iconify-icon icon="mdi:delete"></iconify-icon>
            </a>
        </div>';

            $data[] = [
                $NoticeCategory->id,
                $nameCol,
                $NoticeCategory->description,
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

    public function createModal()
    {

        return view('backend.modules.notice_categories.create_modal');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:191',
            'description' => 'required|string|max:255',
           
        ]);

        // $imagePath = uploadImage($request->file('image'), 'NoticeCategory/images');

        $data = [
            'name'        => ucwords($validated['name']) ,
            'description' => $validated['description'],
            
        ];

        // Create NoticeCategory
        $NoticeCategory = NoticeCategory::create($data);

        return response()->json([
            'status' => 'success',
            'msg'    => 'NoticeCategory created successfully.',
            'data'   => $NoticeCategory,
        ], 201);
    }

    public function editModal(Request $request, NoticeCategory $noticeCategory)
    {

        return view('backend.modules.notice_categories.edit_modal', compact('noticeCategory'));
    }

    // public function update(Request $request, NoticeCategory $NoticeCategory)
    // {
    //     $validated = $request->validate([
    //         'name'        => 'required|string|max:191',
    //         'designation' => 'required|string|max:191',
    //         'phone'       => 'nullable|string|max:50',
    //         'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    //     ]);

    //     $data = [
    //         'name'        => $validated['name'],
    //         'designation' => $validated['designation'],
    //         'phone'       => $validated['phone'] ?? null,
    //     ];

    //     // If new image provided, upload new and delete old
    //     if ($request->hasFile('image')) {
    //         // upload new image
    //         $newImage = uploadImage($request->file('image'), 'NoticeCategory/images');

    //         // delete old image if exists
    //         if (! empty($NoticeCategory->image) && file_exists(public_path($NoticeCategory->image))) {
    //             @unlink(public_path($NoticeCategory->image));
    //         }

    //         $data['image'] = $newImage;
    //     }

    //     // Update NoticeCategory record
    //     $NoticeCategory->update($data);

    //     return response()->json([
    //         'status' => 'success',
    //         'msg'    => 'NoticeCategory updated successfully.',
    //         'data'   => $NoticeCategory,
    //     ], 200);
    // }

    public function update(Request $request, NoticeCategory $noticeCategory)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:191',
            'description' => 'required|string|max:191',
          
        ]);

        $data = [
            'name'        => ucwords($validated['name']),
            'description' => $validated['description'],
      
        ];

        $noticeCategory->update($data);

        return response()->json([
            'status' => 'success',
            'msg'    => 'NoticeCategory updated successfully.',
            'data'   => $noticeCategory,
        ], 200);
    }

    public function destroy(Request $request, NoticeCategory $noticeCategory)
    {
        // delete image
        // if (! empty($noticeCategory->image) && file_exists(public_path($noticeCategory->image))) {
        //     @unlink(public_path($noticeCategory->image));
        // }

        $noticeCategory->delete();

        if ($request->ajax()) {
            return response()->json([
                'status'  => 'success',
                'msg'     => 'NoticeCategory deleted successfully.',
                'data_id' => $noticeCategory->id,
            ]);
        }

        return redirect()->route('noticeCategory.index')->with('success', 'NoticeCategory deleted.');
    }
     public function select2(Request $r)
    {
        
        $q = trim($r->input('q', ''));
        $type = $r->type;
        $base = NoticeCategory::query();
      

        if ($q !== '') {
            $base->where(function($x) use ($q){
                $x->where('name','like',"%{$q}%")
                ;
            });
        }

        $items = $base->orderBy('id')->orderBy('name')
                      ->limit(20)->get(['id','name']);


        return response()->json([
            'results' => $items->map(fn($t)=>[
                'id'   => $t->id,
                'text' => $t->name 
            ])
        ]);
    }

}
