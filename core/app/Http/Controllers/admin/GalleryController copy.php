<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\GalleryImage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index()
    {
        return view('backend.modules.gallery.index');
    }

    public function listAjax(Request $request)
    {
        $columns   = ['id', 'title', 'images', 'video_url', 'description',  'created_at'];
        $draw      = (int) $request->input('draw', 0);
        $start     = (int) $request->input('start', 0);
        $length    = (int) $request->input('length', 10);
        $orderIdx  = (int) $request->input('order.0.column', 0);
        $orderDir  = strtolower($request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $searchVal = trim((string) $request->input('search.value', ''));

        $base = Gallery::query()->select(['id', 'title', 'images', 'video_url', 'description',  'created_at']);
        $total = (clone $base)->count();

        if ($searchVal !== '') {
            $base->where(function ($q) use ($searchVal) {
                $q->where('name', 'like', "%{$searchVal}%");
                $q->where('description', 'like', "%{$searchVal}%");
            });
        }

        $filtered = (clone $base)->count();

        $orderCol = $columns[$orderIdx] ?? 'id';

        $rows = $base->orderBy($orderCol, $orderDir)
            ->skip($start)->take($length)->get();

        $data = [];
        foreach ($rows as $gallery) {
            $imageCol = '';

            $titleCol = '<strong>' . e($gallery->title) . '</strong>';


            $images = GalleryImage::where('gallery_id', $gallery->id)->pluck('images');
            if (!empty($images)) {
                foreach ($images as $image) {

                    $imageUrl = image($image);
                    $imageCol .= '<img src="' . $imageUrl . '" alt="' . e($gallery->title) . '" class="w-50-px h-50-px rounded-circle object-fit-cover">';
                }
            }
            $videoUrls = '<strong>' . e($gallery->video_url) . '</strong>';

            // $videoUrls = Gallery::where('gallery_id', $gallery->id)->pluck('video_url');

            //     $videoCol = '';

            //     if (!empty($videoUrls)) {
            //         foreach ($videoUrls as $url) {


            //             $thumb = getVideoThumbnail($url);

            //             $videoCol .= '
            //     <div class="d-inline-block me-1">
            //         <img src="' . $thumb . '" 
            //              alt="Video thumbnail" 
            //              class="w-50-px h-50-px rounded object-fit-cover border" />
            //     </div>
            // ';
            //         }
            //     }


            $actions = '<div class="d-inline-flex justify-content-end gap-1 w-100">
            <a href="#"
               class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
               bg-success-focus text-success-main AjaxModal"
               data-ajax-modal="' . route('gallery.editModal', $gallery->id) . '"
               data-size="lg"
               data-onsuccess="galleryIndex.onSaved"
               title="Edit">
               <iconify-icon icon="lucide:edit"></iconify-icon>
            </a>

            <a href="#"
               class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
               bg-danger-focus text-danger-main btn-gallery-delete"
               data-id="' . $gallery->id . '"
               data-url="' . route('gallery.destroy', $gallery->id) . '"
               title="Delete">
               <iconify-icon icon="mdi:delete"></iconify-icon>
            </a>
        </div>';

            $data[] = [
                $gallery->id,
                $titleCol,
                $imageCol,
                $videoUrls,
                $gallery->description,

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

        return view('backend.modules.gallery.create_modal');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'nullable|string|max:191',
            'images'       => 'nullable|array|max:10',
            'images.*'     => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'video_url'    => 'nullable|url|max:1000',
            'description'  => 'nullable|string|max:1000',
        ]);

        DB::beginTransaction();
        try {
            $gallery = Gallery::create([
                'title'       => isset($validated['title']) ? ucwords($validated['title']) : null,
                'video_url'   => $validated['video_url'] ?? null,
                'description' => $validated['description'] ?? null,
            ]);


            //  $imagePath = [];
            foreach ($request->file('images') as $image) {

                $imagePath = uploadImage($image, 'gallery/images');
                GalleryImage::create([
                    'gallery_id' => $gallery->id,
                    'images' => $imagePath,
                ]);
            }

            return response()->json([
                'status' => 'success',
                'msg'    => 'Gallery created successfully.',
                'data'   => $gallery,
            ], 201);
        } catch (\Throwable $e) {
            DB::rollBack();


            return response()->json([
                'status' => 'error',
                'msg'    => 'Failed to create gallery.',
                'error'  => $e->getMessage(),
            ], 500);
        }
    }

    public function editModal(Request $request, Gallery $gallery)
    {

        return view('backend.modules.gallery.edit_modal', compact('gallery'));
    }

    // public function update(Request $request, Gallery $gallery)
    // {

    //     $validated = $request->validate([
    //         'title'        => 'nullable|string|max:191',
    //         'images'       => 'nullable|array|max:10',
    //         'images.*'     => 'image|mimes:jpg,jpeg,png,webp|max:2048',
    //         'video_url'    => 'nullable|url|max:1000',
    //         'description'  => 'nullable|string|max:1000',


    //     ]);

    //     $data = [

    //         'title'       => isset($validated['title']) ? ucwords($validated['title']) : null,
    //         'video_url'   => $validated['video_url'] ?? null,
    //         'description' => $validated['description'] ?? null,

    //     ];


    //     $gallery->update($data);
    //     if ($request->hasFile('images')) {
    //         foreach ($request->file('images') as $image) {

    //             $imagePath = uploadImage($image, 'gallery/images');
    //             GalleryImage::create([
    //                 'gallery_id' => $gallery->id,
    //                 'image' => $imagePath,
    //             ]);
    //         }
    //     }
    //     if ($request->removed_images) {
    //         foreach ($request->removed_images as $image) {
    //             $img = GalleryImage::where('id', $image)->first();
    //             if ($img->image) {
    //                 unlink($img->image);
    //             }

    //             $img->delete();
    //         }
    //     }

    //     return response()->json([
    //         'status' => 'success',
    //         'msg'    => 'Gallery updated successfully.',
    //         'data'   => $gallery,
    //     ], 200);
    // }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title'        => 'nullable|string|max:191',
            'images'       => 'nullable|array|max:10',
            'images.*'     => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'video_url'    => 'nullable|url|max:1000',
            'description'  => 'nullable|string|max:1000',
        ]);

        DB::beginTransaction();
        try {

            $gallery = Gallery::findOrFail($id);

            // Update main fields
            $gallery->update([
                'title'       => isset($validated['title']) ? ucwords($validated['title']) : $gallery->title,
                'video_url'   => $validated['video_url'] ?? $gallery->video_url,
                'description' => $validated['description'] ?? $gallery->description,
            ]);


            // If new images are uploaded → append them
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {

                    $imagePath = uploadImage($image, 'gallery/images');
                    GalleryImage::create([
                        'gallery_id' => $gallery->id,
                        'image' => $imagePath,
                    ]);
                }
            }
            if ($request->removed_images) {
                foreach ($request->removed_images as $image) {
                    $img = GalleryImage::where('id', $image)->first();
                    if ($img->image) {
                        unlink($img->image);
                    }

                    $img->delete();
                }
            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'msg'    => 'Gallery updated successfully.',
                'data'   => $gallery,
            ], 200);
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'msg'    => 'Failed to update gallery.',
                'error'  => $e->getMessage(),
            ], 500);
        }
    }

    public function destroy(Request $request, Gallery $gallery)
    {
        // delete image
        if (! empty($gallery->image) && file_exists(($gallery->image))) {
            unlink(($gallery->image));
        }

        $gallery->delete();

        if ($request->ajax()) {
            return response()->json([
                'status'  => 'success',
                'msg'     => 'Gallery photos deleted successfully.',
                'data_id' => $gallery->id,
            ]);
        }

        return redirect()->route('gallery.index')->with('Success', 'Gallery deleted.');
    }
}
