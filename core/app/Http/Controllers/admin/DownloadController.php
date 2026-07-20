<?php
namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Download;
use Illuminate\Http\Request;

class DownloadController extends Controller
{
    public function index()
    {
        return view('backend.modules.downloads.index');
    }

    public function listAjax(Request $request)
    {
        $columns   = ['id', 'title','download_category_id', 'upload_date','file_path','created_at'];
        $draw      = (int) $request->input('draw', 0);
        $start     = (int) $request->input('start', 0);
        $length    = (int) $request->input('length', 10);
        $orderIdx  = (int) $request->input('order.0.column', 0);
        $orderDir  = strtolower($request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $searchVal = trim((string) $request->input('search.value', ''));

        $base = Download::query()->select( ['id', 'title','download_category_id', 'upload_date','file_path','created_at']);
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
        foreach ($rows as $download) {

            $nameCol = '<strong>' . e($download->title) . '</strong>';

            // Fix: handle null category gracefully
            $categoryName = $download->category ? $download->category->name : '<span class="text-muted fst-italic">Category Deleted</span>';

            $actions = '<div class="d-inline-flex justify-content-end gap-1 w-100">
            <a href="#"
               class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
               bg-success-focus text-success-main AjaxModal"
               data-ajax-modal="' . route('downloads.editModal', $download->id) . '"
               data-size="lg"
               data-onsuccess="downloadsIndex.onSaved"
               title="Edit">
               <iconify-icon icon="lucide:edit"></iconify-icon>
            </a>

            <a href="#"
               class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
               bg-danger-focus text-danger-main btn-downloads-delete"
               data-id="' . $download->id . '"
               data-url="' . route('downloads.destroy', $download->id) . '"
               title="Delete">
               <iconify-icon icon="mdi:delete"></iconify-icon>
            </a>
        </div>';
        $file_link = '<a href="'.filePath($download->file_path).'" class="text-primary">Download File</a>';

            $data[] = [
                $download->id,
                $nameCol,
                $categoryName,
                $download->upload_date,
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

    public function createModal()
    {
      
        return view('backend.modules.downloads.create_modal');
    }

    public function store(Request $request)
    {
        // dd($request->all());
      
        $validated = $request->validate([
            'title'        => 'required|string|max:191',
            'download_category_id'  => 'required|integer',
            'upload_date' => 'required|date',
            'file' => 'required|mimes:pdf,docx|max:2048'
           
        ]);

        $file_path = storeFile($request->file('file'), 'downloads/files');

        $data = [
            'title'        => ucwords($validated['title']) ,
            'download_category_id' =>$validated['download_category_id'],
            'upload_date' => $validated['upload_date'],
            'file_path' => $file_path,
            
        ];

        // Create Download
        $downloads = Download::create($data);

        return response()->json([
            'status' => 'success',
            'msg'    => 'Download created successfully.',
            'data'   => $downloads,
        ], 201);
    }

    public function editModal(Request $request, Download $downloads)
    {
      

        return view('backend.modules.downloads.edit_modal', compact('downloads'));
    }

  

    public function update(Request $request, Download $downloads)
    {

        $validated = $request->validate([
            'title'        => 'required|string|max:191',
            'download_category_id'  => 'required|integer',
            'upload_date'  => 'required|date',
            'file'  => 'nullable|mimes:pdf,docx|max:2048',
          
        ]);
      
         $data = [
            'title'        => ucwords($validated['title']),
            'download_category_id' =>$validated['download_category_id'],
            'upload_date' => $validated['upload_date'],
        ];

        if($request->has('file')){
            $file_path = storeFile($request->file('file'), 'downloads/files');
            $data['file_path'] = $file_path;

            if(!empty($downloads->file_path) && file_exists(($downloads->file_path) )){
            unlink(($downloads->file_path));
             
          }
        }

        $downloads->update($data);

        return response()->json([
            'status' => 'success',
            'msg'    => 'Download updated successfully.',
            'data'   => $downloads,
        ], 200);
    }

    public function destroy(Request $request, Download $downloads)
    {
        // delete file
        if (!empty($downloads->file_path) && file_exists(public_path($downloads->file_path))) {
            unlink(public_path($downloads->file_path));
        }

        $downloads->delete();

        if ($request->ajax()) {
            return response()->json([
                'status'  => 'success',
                'msg'     => 'Download deleted successfully.',
                'data_id' => $downloads->id,
            ]);
        }

        return redirect()->route('downloads.index')->with('success', 'Download deleted.');
    }

     public function select2(Request $r)
    {

        $q = trim($r->input('q', ''));
        $type = $r->type;
        $base = Download::query();


        if ($q !== '') {
            $base->where(function ($x) use ($q) {
                $x->where('name', 'like', "%{$q}%");
            });
        }

        $items = $base->orderBy('id','desc')
            ->limit(20)->get(['id', 'title']);


        return response()->json([
            'results' => $items->map(fn($t) => [
                'id'   => $t->id,
                'text' => $t->title
            ])
        ]);
    }

}