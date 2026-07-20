<?php
namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\DownloadCategory;
use Illuminate\Http\Request;

class DownloadCategoryController extends Controller
{
    public function index()
    {
        return view('backend.modules.download_categories.index');
    }

    public function listAjax(Request $request)
    {
        $columns   = ['id', 'name','created_at'];
        $draw      = (int) $request->input('draw', 0);
        $start     = (int) $request->input('start', 0);
        $length    = (int) $request->input('length', 10);
        $orderIdx  = (int) $request->input('order.0.column', 0);
        $orderDir  = strtolower($request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $searchVal = trim((string) $request->input('search.value', ''));

        $base = DownloadCategory::query()->select( ['id', 'name','created_at']);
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
        foreach ($rows as $downloadCategory) {

            $nameCol = '<strong>' . e($downloadCategory->name) . '</strong>';


            $actions = '<div class="d-inline-flex justify-content-end gap-1 w-100">
            <a href="#"
               class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
               bg-success-focus text-success-main AjaxModal"
               data-ajax-modal="' . route('downloadCategory.editModal', $downloadCategory->id) . '"
               data-size="lg"
               data-onsuccess="downloadCategoryIndex.onSaved"
               title="Edit">
               <iconify-icon icon="lucide:edit"></iconify-icon>
            </a>

            <a href="#"
               class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
               bg-danger-focus text-danger-main btn-downloadCategory-delete"
               data-id="' . $downloadCategory->id . '"
               data-url="' . route('downloadCategory.destroy', $downloadCategory->id) . '"
               title="Delete">
               <iconify-icon icon="mdi:delete"></iconify-icon>
            </a>
        </div>';
      

            $data[] = [
                $downloadCategory->id,
                $nameCol,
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
      
        return view('backend.modules.download_categories.create_modal');
    }

    public function store(Request $request)
    {
        // dd($request->all());
      
        $validated = $request->validate([
            'name'        => 'required|string|max:191',
        ]);

        $data = [
            'name'        => ucwords($validated['name']) ,
        ];

        // Create DownloadCategory
        $downloadCategory = DownloadCategory::create($data);

        return response()->json([
            'status' => 'success',
            'msg'    => 'Download Category created successfully.',
            'data'   => $downloadCategory,
        ], 201);
    }

    public function editModal(Request $request, DownloadCategory $downloadCategory)
    {
     

        return view('backend.modules.download_categories.edit_modal', compact('downloadCategory'));
    }

  

    public function update(Request $request, DownloadCategory $downloadCategory)
    {

        $validated = $request->validate([
            'name'        => 'required|string|max:191',
          
        ]);
      
         $data = [
            'name'        => ucwords($validated['name']),
            
        ];

        $downloadCategory->update($data);

        return response()->json([
            'status' => 'success',
            'msg'    => 'Download Category updated successfully.',
            'data'   => $downloadCategory,
        ], 200);
    }

    public function destroy(Request $request, DownloadCategory $downloadCategory)
    {
        // Check if any downloads are attached to this category
        $downloadCount = \App\Models\Download::where('download_category_id', $downloadCategory->id)->count();

        if ($downloadCount > 0) {
            if ($request->ajax()) {
                return response()->json([
                    'status'  => 'error',
                    'msg'     => "Cannot delete: {$downloadCount} download(s) are attached to this category. Remove them first.",
                ], 409);
            }

            return back()->with('error', "Cannot delete: {$downloadCount} download(s) are attached to this category.");
        }
      
        $downloadCategory->delete();

        if ($request->ajax()) {
            return response()->json([
                'status'  => 'success',
                'msg'     => 'DownloadCategory deleted successfully.',
                'data_id' => $downloadCategory->id,
            ]);
        }

        return redirect()->route('download_categories.index')->with('success', 'Download Category deleted.');
    }

     public function select2(Request $r)
    {

        $q = trim($r->input('q', ''));
        $type = $r->type;
        $base = DownloadCategory::query();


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
