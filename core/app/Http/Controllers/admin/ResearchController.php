<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Faculty;
use App\Models\ResearchProject;
use App\Models\ResearchProjectsImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\QueryException;

class ResearchController extends Controller
{
    public function index()
    {
        return view('backend.modules.research_project.index');
    }

    public function listAjax(Request $request)
    {
        $columns   = ['id', 'title', 'slug', 'current_works', 'research_group', 'future_works', 'specialised_equipment', 'image', 'description'];
        $draw      = (int) $request->input('draw');
        $start     = (int) $request->input('start', 0);
        $length    = (int) $request->input('length', 10);
        $orderIdx  = (int) $request->input('order.0.column', 0);
        $orderDir  = strtolower($request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $searchVal = trim($request->input('search.value', ''));

        $base = ResearchProject::query()
            ->select(['id', 'title', 'slug', 'current_works', 'research_group', 'future_works', 'specialised_equipment', 'image', 'description']);

        $total = (clone $base)->count();

        if ($searchVal !== '') {
            $base->where(function ($q) use ($searchVal) {
                $q->where('title', 'like', "%{$searchVal}%")
                    ->orWhere('current_works', 'like', "%{$searchVal}%")
                    ->orWhere('research_group', 'like', "%{$searchVal}%")
                    ->orWhere('future_works', 'like', "%{$searchVal}%")
                    ->orWhere('specialised_equipment', 'like', "%{$searchVal}%")
                    ->orWhere('description', 'like', "%{$searchVal}%");
            });
        }

        $filtered = (clone $base)->count();

        $orderCol = $columns[$orderIdx] ?? 'id';

        $rows = $base->orderBy($orderCol, $orderDir)
            ->skip($start)->take($length)->get();

        $data = [];
        foreach ($rows as $research) {
            // Title column (title + small meta)
            $titleCol = '<strong>' . e($research->title) . '</strong>';
            $slug  = e($research->slug ?? '—');

            // Short versions of long fields
            $currentWorks = Str::limit(strip_tags($research->current_works ?? ''), 30, '...');
            $futureWorks  = Str::limit(strip_tags($research->future_works ?? ''), 30, '...');
            $specialised  = Str::limit(strip_tags($research->specialised_equipment ?? ''), 30, '...');
            $description  = Str::limit(strip_tags($research->description ?? ''), 50, '...');

            // Image column
            // $imageCol = '—';
            // if (!empty($research->image)) {
            //     $imageUrl = function_exists('image') ? image($research->image) : asset($research->image);
            //     $imageCol = '<img src="' . e($imageUrl) . '" alt="' . e($research->title) . '" class="w-50-px h-50-px rounded object-fit-cover">';
            // }
            $imageCol = '—';
            //single image
            if (!empty($research->image)) {
                $imageUrl = function_exists('image') ? image($research->image) : asset($research->image);
                $imageCol = '<img src="' . e($imageUrl) . '" alt="' . e($research->name) . '" class="w-50-px h-50-px rounded-circle object-fit-cover">';
            }
            // Multiple images (research_images many-to-many or hasMany)
            elseif ($research->images && $research->images->count() > 0) {

                $html = '';

                foreach ($research->images as $img) {
                    $url = function_exists('image') ? image($img->image_url) : asset($img->image_url);
                    $html .= '<img src="' . e($url) . '"
                    class="w-50-px h-50-px rounded object-fit-cover me-1">';
                }

                $imageCol = $html;
            }
            // Routes
            $editUrl   = route('defense.research.edit', $research->id);
            $deleteUrl = route('defense.research.destroy', $research->id);

            $actions = '<div class="d-inline-flex justify-content-end gap-1 w-100">
            <a href="' . $editUrl . '"
               class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
               bg-success-focus text-success-main"
               title="Edit">
               <iconify-icon icon="lucide:edit"></iconify-icon>
            </a>

            <a href="#"
               class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
               bg-danger-focus text-danger-main btn-research-delete"
               data-id="' . $research->id . '"
               data-url="' . $deleteUrl . '"
               title="Delete">
               <iconify-icon icon="mdi:delete"></iconify-icon>
            </a>
        </div>';

            $data[] = [
                $research->id,
                $titleCol,
                $slug,
                $currentWorks,
                e($research->research_group ?? '—'),
                $futureWorks,
                $specialised,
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
        $faculties = Faculty::orderBy('name')->get();

        return view('backend.modules.research_project.create', compact('faculties'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'                 => 'required',
            'slug'                  => 'nullable|unique:research_projects,slug',
            'current_works'         => 'nullable',
            'research_group'        => 'nullable',
            'future_works'          => 'nullable',
            'specialised_equipment' => 'nullable',
            'description'           => 'nullable',
            'image'             => 'nullable|array',
            'image.*'           => 'image|mimes:jpeg,png,jpg,gif,webp',

        ]);

        // Create research first
        $research = new ResearchProject();
        $research->title        = $request->title;
        $research->slug         = $request->slug ?: Str::slug($request->title);
        $research->current_works    = $request->current_works;
        $research->research_group    = $request->research_group;
        $research->future_works    = $request->future_works;
        $research->specialised_equipment    = $request->specialised_equipment;
        $research->description = $request->description;

        $research->save();


        $uploadedImages = [];

        // Save Multiple Images
        if ($request->hasFile('image')) {
            foreach ($request->file('image') as $file) {

                $path = uploadImage($file, 'researchprojects/image');

                $research->images()->create([
                    'image_url' => $path,
                ]);

                $uploadedImages[] = $path;
            }
        }
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Research created successfully.',
                'data'    => $research,
                'images'  => $uploadedImages,
            ]);
        }
        return redirect()->route('defense.research.index')->with('success', 'Research created successfully.');
    }

    public function edit($id)
    {
        $research = ResearchProject::findOrFail($id);
        return view('backend.modules.research_project.edit', compact('research'));
    }

    // public function update(Request $request, $id)
    // {
    //     // Find record
    //     $research = ResearchProject::findOrFail($id);

    //     // 1. Validate Request
    //     $validated = $request->validate([
    //         'title'                 => 'required|string|max:191',
    //         'current_works'         => 'nullable|string',
    //         'research_group'        => 'nullable|string|max:191',
    //         'future_works'          => 'nullable|string',
    //         'specialised_equipment' => 'nullable|string',
    //         'description'           => 'nullable|string',
    //         'image.*' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif',
    //         'removed_images' => 'nullable|array',
    //         'removed_images.*' => 'integer',
    //     ]);

    //     // 2. Handle Image Upload (delete old if new uploaded)
    //     $imagePath = $research->image;

    //     if ($request->hasFile('image')) {
    //         // delete old image if exists
    //         if (!empty($research->image) && file_exists(public_path($research->image))) {
    //             @unlink(public_path($research->image));
    //         }

    //         // upload new image
    //         $imagePath = uploadImage($request->file('image'), 'research/images');
    //     }

    //     // 3. Update Research fields
    //     $research->title                 = $validated['title'];
    //     $research->current_works         = $validated['current_works'] ?? null;
    //     $research->research_group        = $validated['research_group'] ?? null;
    //     $research->future_works          = $validated['future_works'] ?? null;
    //     $research->specialised_equipment = $validated['specialised_equipment'] ?? null;
    //     $research->description           = $validated['description'] ?? null;
    //     $research->image                 = $imagePath;

    //     // 4. Save updates
    //     $research->save();

    //     // 5. AJAX or Normal Response
    //     if ($request->ajax() || $request->wantsJson()) {
    //         return response()->json([
    //             'status' => 'success',
    //             'msg'    => 'Research updated successfully.',
    //             'data'   => $research,
    //             'image'  => $imagePath,
    //         ], 200);
    //     }

    //     return redirect()
    //         ->route('defense.research.index')
    //         ->with('success', 'Research updated successfully.');
    // }


    public function update(Request $request, $id)
    {
        $request->validate([

            'current_works'         => 'nullable',
            'title'                 => 'nullable',
            'slug'                  => 'nullable',
            'research_group'        => 'nullable',
            'future_works'          => 'nullable',
            'specialised_equipment' => 'nullable',
            'description'           => 'nullable',
            'image.*'               => 'nullable|image|mimes:jpg,jpeg,png,webp,gif',
            'removed_images'        => 'nullable|array',
            'removed_images.*'      => 'integer',
        ]);

        $research = ResearchProject::findOrFail($id);

        DB::beginTransaction();

        try {
            // Update basic fields
            $research->update([
                'current_works' => $request->input('current_works'),
                'title' => $request->input('title'),
                'slug' => $request->input('slug'),
                'research_group' => $request->input('research_group'),
                'future_works' => $request->input('future_works'),
                'specialised_equipment' => $request->input('specialised_equipment'),
                'description' => $request->input('description'),
            ]);

            // Remove requested images
            $removed = $request->input('removed_images', []);
            if (!empty($removed) && is_array($removed)) {
                foreach ($removed as $imgId) {
                    $img = ResearchProjectsImage::find($imgId);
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
                    $path = uploadImage($file, 'researchprojects/image');
                    ResearchProjectsImage::create([
                        'research_projects_id' => $research->id,
                        'image_url' => $path,
                    ]);
                }
            }


            DB::commit();

            $research->load('images');

            return redirect()
                ->route('defense.research.index')
                ->with('success', 'ResearchProject updated successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('ResearchProject update failed: ' . $e->getMessage(), ['exception' => $e]);

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong while updating the research/project.'
            ], 500);
        }
    }

    // public function destroy(Request $request, $id)
    // {
    //     $research = ResearchProject::findOrFail($id);

    //     try {
    //         // If model uses SoftDeletes, prefer soft-delete (do not remove image file).
    //         $usesSoftDeletes = in_array(
    //             SoftDeletes::class,
    //             class_uses($research)
    //         );

    //         // If NOT using SoftDeletes, remove image file from disk (if exists)
    //         if (!$usesSoftDeletes && !empty($research->image)) {
    //             $imgPath = public_path($research->image);
    //             if (file_exists($imgPath)) {
    //                 @unlink($imgPath);
    //             }
    //         }

    //         // Delete record (will soft-delete if model uses SoftDeletes)
    //         $research->delete();

    //         $message = 'Research deleted successfully.';

    //         if ($request->ajax() || $request->wantsJson()) {
    //             return response()->json([
    //                 'status' => 'success',
    //                 'msg'    => $message,
    //             ], 200);
    //         }

    //         return redirect()->route('defense.research.index')
    //             ->with('success', $message);
    //     } catch (QueryException $ex) {
    //         // Likely a foreign key constraint or DB level block
    //         $msg = 'Cannot delete this research because it is referenced by other records.';
    //         if ($request->ajax() || $request->wantsJson()) {
    //             return response()->json([
    //                 'status' => 'error',
    //                 'msg'    => $msg,
    //             ], 422);
    //         }

    //         return redirect()->back()->with('error', $msg);
    //     } catch (\Throwable $th) {
    //         // Generic fallback
    //         \Log::error('Research delete failed: ' . $th->getMessage());

    //         $msg = 'Delete failed. Please try again later.';
    //         if ($request->ajax() || $request->wantsJson()) {
    //             return response()->json([
    //                 'status' => 'error',
    //                 'msg'    => $msg,
    //             ], 500);
    //         }

    //         return redirect()->back()->with('error', $msg);
    //     }
    // }

    public function destroy(Request $request, ResearchProject $research)
    {
        $research->delete();

        if ($request->ajax()) {
            return response()->json([
                'status'  => 'success',
                'msg'     => 'Research/Project deleted successfully.',
                'data_id' => $research->id,
            ], 200);
        }

        return redirect()->route('defense.research.index')->with('success', 'Research/Project deleted.');
    }
}
