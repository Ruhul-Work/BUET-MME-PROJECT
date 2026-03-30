<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\NewsEvents;
use App\Models\NewsEventsImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class NewsEventController extends Controller
{
    public function index()
    {
        return view('backend.modules.news_events.index');
    }

    public function listAjax(Request $request)
    {
        $columns   = ['id', 'event_type', 'title', 'location', 'start_date', 'end_date', 'start_time', 'end_time', 'image', 'description'];
        $draw      = (int) $request->input('draw');
        $start     = (int) $request->input('start', 0);
        $length    = (int) $request->input('length', 10);
        $orderIdx  = (int) $request->input('order.0.column', 0);
        $orderDir  = strtolower($request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $searchVal = trim($request->input('search.value', ''));

        // base query
        $base = NewsEvents::query()
            ->select(['id', 'event_type', 'title', 'location', 'start_date', 'end_date', 'start_time', 'end_time', 'image', 'description']);

        $total = (clone $base)->count();

        // search
        if ($searchVal !== '') {
            $base->where(function ($q) use ($searchVal) {
                $q->where('event_type', 'like', "%{$searchVal}%")
                    ->orWhere('title', 'like', "%{$searchVal}%")
                    ->orWhere('location', 'like', "%{$searchVal}%")
                    ->orWhere('start_date', 'like', "%{$searchVal}%")
                    ->orWhere('end_date', 'like', "%{$searchVal}%")
                    ->orWhere('start_time', 'like', "%{$searchVal}%")
                    ->orWhere('end_time', 'like', "%{$searchVal}%")
                    ->orWhere('description', 'like', "%{$searchVal}%");
            });
        }

        $filtered = (clone $base)->count();

        $orderCol = $columns[$orderIdx] ?? 'id';

        $rows = $base->orderBy($orderCol, $orderDir)
            ->skip($start)->take($length)->get();

        $data = [];
        foreach ($rows as $news) {
            $eventCol  = e($news->event_type ?? '—');

            $titleCol = '<strong>' . e($news->title) . '</strong><br>';

            $location = e($news->location ?? '—');
            
            $date = '<strong> Start: ' .'</strong>'. e($news->start_date) . '<br>'
            .'<strong> End: ' .'</strong>'. e($news->end_date) . '<br>';

            $time = '<strong> Start: ' .'</strong>'. e($news->start_time) . '<br>'
            .'<strong> End: ' .'</strong>'. e($news->end_time) . '<br>';

            $imageCol = '—';
            //single image
            if (!empty($news->image)) {
                $imageUrl = function_exists('image') ? image($news->image) : asset($news->image);
                $imageCol = '<img src="' . e($imageUrl) . '" alt="' . e($news->name) . '" class="w-50-px h-50-px rounded-circle object-fit-cover">';
            }
            // Multiple images (news_images many-to-many or hasMany)
            elseif ($news->images && $news->images->count() > 0) {

                $html = '';

                foreach ($news->images as $img) {
                    $url = function_exists('image') ? image($img->image_url) : asset($img->image_url);
                    $html .= '<img src="' . e($url) . '" 
                    class="w-50-px h-50-px rounded object-fit-cover me-1">';
                }

                $imageCol = $html;
            }

            $description = Str::limit(strip_tags($news->description ?? '—'), 50, '...');


            $editUrl   = route('news.edit', $news->id);
            $deleteUrl = route('news.destroy', $news->id);

            $actions = '<div class="d-inline-flex justify-content-end gap-1 w-100">
            <a href="' . $editUrl . '"
                class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
                bg-success-focus text-success-main"
                title="Edit">
                <iconify-icon icon="lucide:edit"></iconify-icon>
            </a>

            <a href="#"
                class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
                bg-danger-focus text-danger-main btn-news-delete"
                data-id="' . $news->id . '"
                data-url="' . $deleteUrl . '"
                title="Delete">
                <iconify-icon icon="mdi:delete"></iconify-icon>
            </a>
        </div>';

            $data[] = [
                $news->id,
                $eventCol,
                $titleCol,
                $location,
                $date,
                $time,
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

        return view('backend.modules.news_events.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'event_type'        => 'nullable',
            'title'             => 'nullable',
            'location'          => 'nullable',
            'start_date'        => 'nullable',  //date,
            'end_date'          => 'nullable',  //'required|date|after_or_equal:start_date',
            'start_time'        => 'nullable',
            'end_time'          => 'nullable', 
            'image'             => 'nullable|array',
            'image.*'           => 'image|mimes:jpeg,png,jpg,gif,webp',
            'description'       => 'nullable|',

        ]);

        // Create Event first
        $news = new NewsEvents();
        $news->event_type        = $request->event_type;
        $news->title    = $request->title;
        $news->location    = $request->location;
        $news->start_date   = $request->start_date;
        $news->end_date     = $request->end_date;
        $news->start_time   = $request->start_time;
        $news->end_time     = $request->end_time;
        $news->description = $request->description;

        $news->save();

        $uploadedImages = [];

        // Save Multiple Images
        if ($request->hasFile('image')) {
            foreach ($request->file('image') as $file) {

                $path = uploadImage($file, 'newsevents/image');

                $news->images()->create([
                    'image_url' => $path,
                ]);

                $uploadedImages[] = $path;
            }
        }
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'News & Events created successfully.',
                'data'    => $news,
                'images'  => $uploadedImages,
            ]);
        }
        return redirect()->route('news.index')->with('success', 'News & Events created successfully.');
    }
    public function edit($id)
    {

        $news = NewsEvents::findOrFail($id);

        return view('backend.modules.news_events.edit', compact('news'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'event_type' => 'nullable',
            'title' => 'nullable',
            'location' => 'nullable',
            'start_date'        => 'nullable',
            'end_date'          => 'nullable',
            'start_time'        => 'nullable',
            'end_time'          => 'nullable',
            'image.*' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif',
            'removed_images' => 'nullable|array',
            'removed_images.*' => 'integer',
            'description.*' => 'nullable',
        ]);

        $news = NewsEvents::findOrFail($id);

        DB::beginTransaction();

        try {
            // Update basic fields
            $news->update([
                'event_type' => $request->input('event_type'),
                'title' => $request->input('title'),
                'location' => $request->input('location'),
                'start_date' => $request->input('start_date'),
                'end_date' => $request->input('end_date'),
                'start_time' => $request->input('start_time'),
                'end_time' => $request->input('end_time'),
                'description' => $request->input('description'),
            ]);

            // Remove requested images
            $removed = $request->input('removed_images', []);
            if (!empty($removed) && is_array($removed)) {
                foreach ($removed as $imgId) {
                    $img = NewsEventsImage::find($imgId);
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
                    $path = uploadImage($file, 'newsevents/image');
                    NewsEventsImage::create([
                        'news_events_id' => $news->id,
                        'image_url' => $path,
                    ]);
                }
            }


            DB::commit();

            $news->load('images');

            // return response()->json([
            //     'success' => true,
            //     'message' => 'News & Event updated successfully',
            //     'data' => $news,
            // ]);
            return redirect()
                ->route('news.index')
                ->with('success', 'News & Events updated successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('News & Event update failed: ' . $e->getMessage(), ['exception' => $e]);

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong while updating the event.'
            ], 500);
        }
    }

    public function destroy(Request $request, NewsEvents $news)
    {
        $news->delete();

        if ($request->ajax()) {
            return response()->json([
                'status'  => 'success',
                'msg'     => 'News and Events deleted successfully.',
                'data_id' => $news->id,
            ], 200);
        }

        return redirect()->route('news.index')->with('success', 'News and Events deleted.');
    }
}
