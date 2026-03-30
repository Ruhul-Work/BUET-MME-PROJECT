<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceGallery;
use App\Models\ServiceGalleryImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ServiceGalleryController extends Controller
{
    public function index()
    {
        return view('backend.modules.service_gallery.index');
    }

    public function listAjax(Request $request)
    {
        $columns   = ['id', 'title', 'image', 'description'];
        $draw      = (int) $request->input('draw');
        $start     = (int) $request->input('start', 0);
        $length    = (int) $request->input('length', 10);
        $orderIdx  = (int) $request->input('order.0.column', 0);
        $orderDir  = strtolower($request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $searchVal = trim($request->input('search.value', ''));

        // base query
        $base = ServiceGallery::query()
            ->select(['id', 'title', 'image', 'description']);

        $total = (clone $base)->count();

        // search
        if ($searchVal !== '') {
            $base->where(function ($q) use ($searchVal) {
                $q->where('name', 'like', "%{$searchVal}%")
                    ->orWhere('description', 'like', "%{$searchVal}%");
            });
        }

        $filtered = (clone $base)->count();

        $orderCol = $columns[$orderIdx] ?? 'id';

        $rows = $base->orderBy($orderCol, $orderDir)
            ->skip($start)->take($length)->get();

        $data = [];
        foreach ($rows as $servicegallery) {
            $titleCol = '<strong>' . e($servicegallery->title) . '</strong><br>';

            $description = Str::limit(strip_tags($servicegallery->description ?? ''), 50, '...');

            // $imagesCol = '';

            // if (!empty($gallery->images)) {
            //     $images = json_decode($gallery->images, true);

            //     if (is_array($images)) {
            //         foreach ($images as $img) {
            //             $imagesUrl = function_exists('image') ? image($img) : asset($img);
            //             $imagesCol .= '<img src="' . e($imagesUrl) . '" 
            //                 class="w-40-px h-40-px rounded-circle object-fit-cover me-1">';
            //         }
            //     }
            // }
            $imageCol = '—';
            //single image
            if (!empty($servicegallery->image)) {
                $imageUrl = function_exists('image') ? image($servicegallery->image) : asset($servicegallery->image);
                $imageCol = '<img src="' . e($imageUrl) . '" alt="' . e($servicegallery->name) . '" class="w-50-px h-50-px rounded-circle object-fit-cover">';
            }
            // Multiple images (gallery many-to-many or hasMany)
            elseif ($servicegallery->images && $servicegallery->images->count() > 0) {

                $html = '';

                foreach ($servicegallery->images as $img) {
                    $url = function_exists('image') ? image($img->image_url) : asset($img->image_url);
                    $html .= '<img src="' . e($url) . '" 
                    class="w-50-px h-50-px rounded object-fit-cover me-1">';
                }

                $imageCol = $html;
            }


            $editUrl   = route('serviceGallery.edit', $servicegallery->id);
            $deleteUrl = route('serviceGallery.destroy', $servicegallery->id);

            $actions = '<div class="d-inline-flex justify-content-end gap-1 w-100">
            <a href="' . $editUrl . '"
                class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
                bg-success-focus text-success-main"
                title="Edit">
                <iconify-icon icon="lucide:edit"></iconify-icon>
            </a>

            <a href="#"
                class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
                bg-danger-focus text-danger-main btn-servicegallery-delete"
                data-id="' . $servicegallery->id . '"
                data-url="' . $deleteUrl . '"
                title="Delete">
                <iconify-icon icon="mdi:delete"></iconify-icon>
            </a>
        </div>';

            $data[] = [
                $servicegallery->id,
                $titleCol,
                $imageCol,
                $description,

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

        return view('backend.modules.service_gallery.create');
    }

    public function store(Request $request)
    {
        $request->validate([

            'title'             => 'nullable',
            'image'             => 'nullable|array',
            'image.*'           => 'image|mimes:jpeg,png,jpg,gif,webp',
            'description'       => 'nullable',

        ]);

        // Create Event first
        $servicegallery = new ServiceGallery();
        $servicegallery->title    = $request->title;
        $servicegallery->description = $request->description;

        $servicegallery->save();

        $uploadedImages = [];

        // Save Multiple Images
        if ($request->hasFile('image')) {
            foreach ($request->file('image') as $file) {

                $path = uploadImage($file, 'servicegallery/image');

                $servicegallery->images()->create([
                    'image_url' => $path,
                ]);

                $uploadedImages[] = $path;
            }
        }
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Service Gallery created successfully.',
                'data'    => $servicegallery,
                'images'  => $uploadedImages,
            ]);
        }
        return redirect()->route('serviceGallery.index')->with('success', 'Service Gallery created successfully.');
    }

    public function edit($id)
    {
        $servicegallery = ServiceGallery::findOrFail($id);

        return view('backend.modules.service_gallery.edit', compact('servicegallery'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title'             => 'nullable',
            'image.*'           => 'nullable|image|mimes:jpg,jpeg,png,webp,gif',
            'removed_images'    => 'nullable|array',
            'removed_images.*'  => 'integer',
            'description'     => 'nullable',
        ]);

        $servicegallery = ServiceGallery::findOrFail($id);

        DB::beginTransaction();

        try {
            // Update basic fields
            $servicegallery->update([
                'title'         => $request->input('title'),
                'video_url'     => $request->input('video_url'),
                'description'   => $request->input('description'),
            ]);

            // Remove requested images
            $removed = $request->input('removed_images', []);
            if (!empty($removed) && is_array($removed)) {
                foreach ($removed as $imgId) {
                    $img = ServiceGalleryImage::find($imgId);
                    if ($img) {
                        $storedPath = $img->image_url;

                        // Normalize to disk path (relative to storage/app/public)
                        if (Str::startsWith($storedPath, 'storage/')) {
                            $diskPath = Str::after($storedPath, 'storage/');
                        } else {
                            $diskPath = $storedPath;
                        }

                        if ($diskPath && Storage::disk('public')->exists($diskPath)) {
                            Storage::disk('public')->delete($diskPath);
                        }

                        $img->delete();
                    }
                }
            }

            // Handle new uploads - store on public disk and save as 'storage/<path>'
            if ($request->hasFile('image')) {
                foreach ($request->file('image') as $file) {
                    $path = uploadImage($file, 'servicegallery/image');
                    ServiceGalleryImage::create([
                        'service_gallery_id' => $servicegallery->id,
                        'image_url' => $path,
                    ]);
                }
            }


            DB::commit();

            $servicegallery->load('images');


            return redirect()
                ->route('serviceGallery.index')
                ->with('success', 'Service Gallery updated successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Service Gallery update failed: ' . $e->getMessage(), ['exception' => $e]);

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong while updating the event.'
            ], 500);
        }
    }

    public function destroy(Request $request, ServiceGallery $gallery)
    {
        // delete image
        if (! empty($servicegallery->image) && file_exists(($servicegallery->image))) {
            unlink(($servicegallery->image));
        }

        $gallery->delete();

        if ($request->ajax()) {
            return response()->json([
                'status'  => 'success',
                'msg'     => 'Service Gallery deleted successfully.',
                'data_id' => $gallery->id,
            ]);
        }

        return redirect()->route('serviceGallery.index')->with('Success', 'Service-Gallery deleted.');
    }
}
