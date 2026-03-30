<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function index()
    {
        return view('backend.modules.banners.index');
    }

    public function listAjax(Request $request)
    {
        $columns   = ['id', 'title', 'sub_title', 'image', 'created_at'];
        $draw      = (int) $request->input('draw', 0);
        $start     = (int) $request->input('start', 0);
        $length    = (int) $request->input('length', 10);
        $orderIdx  = (int) $request->input('order.0.column', 0);
        $orderDir  = strtolower($request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $searchVal = trim((string) $request->input('search.value', ''));

        $base = Banner::query()->select(['id', 'title', 'sub_title', 'image', 'created_at']);
        $total = (clone $base)->count();

        if ($searchVal !== '') {
            $base->where(function ($q) use ($searchVal) {
                $q->where('title', 'like', "%{$searchVal}%");
            });
        }

        $filtered = (clone $base)->count();

        $orderCol = $columns[$orderIdx] ?? 'id';

        $rows = $base->orderBy($orderCol, $orderDir)
            ->skip($start)->take($length)->get();

        $data = [];
        foreach ($rows as $banner) {
            $nameCol = '<strong>' . e($banner->title) . '</strong>';

            $imageUrl = image($banner->image);
            $imageCol = '<img src="' . $imageUrl . '" alt="' . e($banner->title) . '" class="w-50-px h-50-px rounded-circle object-fit-cover">';




            $actions = '<div class="d-inline-flex justify-content-end gap-1 w-100">
            <a href="#"
               class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
               bg-success-focus text-success-main AjaxModal"
               data-ajax-modal="' . route('banner.editModal', $banner->id) . '"
               data-size="lg"
               data-onsuccess="bannerIndex.onSaved"
               title="Edit">
               <iconify-icon icon="lucide:edit"></iconify-icon>
            </a>

            <a href="#"
               class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
               bg-danger-focus text-danger-main btn-banner-delete"
               data-id="' . $banner->id . '"
               data-url="' . route('banner.destroy', $banner->id) . '"
               title="Delete">
               <iconify-icon icon="mdi:delete"></iconify-icon>
            </a>
        </div>';

            $data[] = [
                $banner->id,
                $nameCol,
                $banner->sub_title,
                $imageCol,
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

        return view('backend.modules.banners.create_modal');
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $validated = $request->validate([
            'title'        => 'required|string|max:191',
            'sub_title' => 'nullable|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',

        ]);

        $imagePath = uploadImage($request->file('image'), 'banners');

        $data = [
            'title'        => ucwords($validated['title']),
            'sub_title' => $validated['sub_title'] ?? null,
            'image'  => $imagePath
        ];

        // Create Lab
        $banner = Banner::create($data);



        return response()->json([
            'status' => 'success',
            'msg'    => 'Lab created successfully.',
            'data'   => $banner,
        ], 201);
    }

    public function editModal(Request $request, Banner $banner)
    {

        return view('backend.modules.banners.edit_modal', compact('banner'));
    }



    public function update(Request $request, Banner $banner)
    {

        $validated = $request->validate([
            'title'        => 'required|string|max:191',
            'sub_title' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
        
        $data = [
            'title'        => ucwords($validated['title']),
            'sub_title' => $validated['sub_title'] ?? null,

        ];

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = uploadImage($request->file('image'), 'banners');
            $data['image'] = $imagePath;
            if(file_exists($banner->image))
            unlink($banner->image);
        }




        $banner->update($data);


        return response()->json([
            'status' => 'success',
            'msg'    => 'Banner updated successfully.',
            'data'   => $banner,
        ], 200);
    }

    public function destroy(Request $request, Banner $banner)
    {
        // delete image
        if (! empty($banner->image) && file_exists(($banner->image))) {
            unlink(($banner->image));
        }

        $banner->delete();

        if ($request->ajax()) {
            return response()->json([
                'status'  => 'success',
                'msg'     => 'Banner deleted successfully.',
                'data_id' => $banner->id,
            ]);
        }

        return redirect()->route('banners.index')->with('Success', 'Banner deleted.');
    }
}
