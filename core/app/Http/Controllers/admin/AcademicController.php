<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Academic;
use App\Models\AcademicCategory;
use App\Models\Course;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class AcademicController extends Controller
{
    public function index()
    {
        return view('backend.modules.academics.index');
    }

    public function listAjax(Request $request)
    {
        $columns   = ['id', 'name', 'slug',  'category_id', 'image', 'courses', 'syllabus', 'pre_requisites'];
        $draw      = (int) $request->input('draw');
        $start     = (int) $request->input('start', 0);
        $length    = (int) $request->input('length', 10);
        $orderIdx  = (int) $request->input('order.0.column', 0);
        $orderDir  = strtolower($request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $searchVal = trim($request->input('search.value', ''));

        // base query
        $base = Academic::query()
            ->select(['id', 'name', 'slug',  'category_id', 'image', 'courses', 'syllabus', 'pre_requisites']);

        $total = (clone $base)->count();

        // search
        if ($searchVal !== '') {
            $base->where(function ($q) use ($searchVal) {
                $q->where('name', 'like', "%{$searchVal}%")
                    ->orWhere( 'category_id', 'like', "%{$searchVal}%")
                    ->orWhere('courses', 'like', "%{$searchVal}%")
                    ->orWhere('syllabus', 'like', "%{$searchVal}%")
                    ->orWhere('pre_requisites', 'like', "%{$searchVal}%");
            });
        }

        $filtered = (clone $base)->count();

        $orderCol = $columns[$orderIdx] ?? 'id';

        $rows = $base->orderBy($orderCol, $orderDir)
            ->skip($start)->take($length)->get();

        $data = [];
        foreach ($rows as $academic) {
            $nameCol = '<strong>' . e($academic->name) . '</strong><br>';

            $slug  = e($academic->slug ?? '—');


            //$categories  = e($academic->category->title ?? '—');
           $category = e(optional($academic->category)->title ?? '—');

            //$sub_categories = e($academic->subcategory->title ?? '—');

            // $subnames = $academic->subCategories->pluck('title')->implode(', '); // returns '' if none
            // $subName = $subnames ?: '—';

        $courses = '';

            $courseCollection = $academic->courses()->get();

            if ($courseCollection->count()) {

                foreach ($courseCollection as $course) {
                    $courses .= '<div class="mb-2">'
                        . '<strong>' . e($course->title) . '</strong><br>'
                        . '<small class="text-muted">Course Code: '
                        . e($course->course_code ?? '—')
                        . '</small><br>'
                        . '</div>';
                }
            } else {
                $courses = '<span class="text-muted">No course assigned</span>';
            }

            $imageCol = '—';
            if (!empty($academic->image)) {
                $imageUrl = function_exists('image') ? image($academic->image) : asset($academic->image);
                $imageCol = '<img src="' . e($imageUrl) . '" alt="' . e($academic->name) . '" class="w-50-px h-50-px object-fit-cover">';
            }



            $syllabus = Str::limit(strip_tags($academic->syllabus ?? '—'), 40, '...');


            //$credits  = e($academic->credits ?? '—');
            $pre_requisites = Str::limit(strip_tags($academic->pre_requisites ?? '—'), 40, '...');


            $editUrl   = route('academic.edit', $academic->id);
            $deleteUrl = route('academic.destroy', $academic->id);

            $actions = '<div class="d-inline-flex justify-content-end gap-1 w-100">
            <a href="' . $editUrl . '"
                class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
                bg-success-focus text-success-main"
                title="Edit">
                <iconify-icon icon="lucide:edit"></iconify-icon>
            </a>

            <a href="#"
                class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
                bg-danger-focus text-danger-main btn-academic-delete"
                data-id="' . $academic->slug . '"
                data-url="' . $deleteUrl . '"
                title="Delete">
                <iconify-icon icon="mdi:delete"></iconify-icon>
            </a>
        </div>';

            $data[] = [
                $academic->id,
                $nameCol,
                $slug,
                $category,
                //$sub_categories,
                //$subName,
                $courses,
                $imageCol,
                $syllabus,
                //$credits,
                $pre_requisites,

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
        $categories = AcademicCategory::select('id', 'title')->orderBy('title')->get();
        $courses = Course::select('id', 'title', 'credit')->orderBy('title')->get();

        return view('backend.modules.academics.create', compact('categories', 'courses'));
    }



public function store(Request $request)
{
    $validated = $request->validate([
        'name'           => 'nullable|string',
        'slug'           => 'nullable|string',
        'category_id'    => 'required|exists:academic_category,id',
        'courses'           => 'nullable|array',
'courses.*'         => 'exists:courses,id',
'image'             => 'nullable|image|mimes:jpg,png,jpeg',

        'syllabus'       => 'nullable',
        'pre_requisites' => 'nullable',
    ]);



    $academic = Academic::create([
        'name'           => $validated['name'] ?? null,
        'slug'           => $validated['slug'] ?? null,
        'category_id'    => $validated['category_id'],
        'courses'        => $validated['courses'] ?? null,
        'image'       => $validated['image'] ?? null,
        'syllabus'       => $validated['syllabus'] ?? null,
        'pre_requisites' => $validated['pre_requisites'] ?? null,

    ]);


$academic = DB::transaction(function () use ($validated, $request) {

            $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = uploadImage($request->file('image'), 'academic/images');
            }

            $academic = new Academic();
            $academic->name           = $validated['name'] ?? null;
            $academic->slug           = $validated['slug'] ?? null;
            $academic->categories     = $validated['categories'] ?? []; // ✅ JSON store
            //$academic->courses        = $validated['courses'] ?? [];  //academic mother table course field e store
            $academic->image             = $imagePath ?? null;
            $academic->syllabus       = $validated['syllabus'] ?? null;
            $academic->pre_requisites = $validated['pre_requisites'] ?? null;

            if (!empty($validated['courses'])) {
                $academic->courses = json_encode(array_values($validated['courses']));
            } else {
                $academic->courses = null;
            }


            $academic->save();

            if (!empty($validated['courses'])) {
                $academic->courses()->sync($validated['courses']);
            }

            return $academic->load('courses');
        });

    if ($request->ajax() || $request->wantsJson()) {
        return response()->json([
            'status' => 'success',
            'msg'    => 'Academic created successfully.',
            'data'   => $academic,
        ], 201);
    }

    return redirect()
        ->route('academic.index')
        ->with('success', 'Academic created successfully.');
}


    // public function subcategoriesByCategory($categoryId)
    // {
    //     $subcategories = SubAcademicCategory::where('category_id', $categoryId)
    //         ->where('is_active', 1)
    //         ->orderBy('title')
    //         ->get(['id', 'title']);

    //     return response()->json($subcategories);
    // }

    public function edit(Academic $academic)
    {
        $categories = AcademicCategory::select('id', 'title')->orderBy('title')->get();
        $courses = Course::select('id', 'title', 'credit')->orderBy('title')->get();

        $dbSelected = $academic->courses()->pluck('courses.id')->toArray();
        $selectedCourses = old('courses', $dbSelected);

        return view('backend.modules.academics.edit', compact('academic', 'categories', 'courses','selectedCourses'));
    }


   public function update(Request $request, $id)
{
    $academic = Academic::findOrFail($id);

    $validated = $request->validate([
        'name'           => 'nullable|string',
        'slug'           => 'nullable|string',
        'category_id'    => 'required|exists:academic_category,id',

        'courses'           => 'nullable|array',
'courses.*'         => 'exists:courses,id',
'image'             => 'nullable|mimes:jpg,png,jpeg',

        'syllabus'       => 'nullable',
        'pre_requisites' => 'nullable',
    ]);

    $academic = DB::transaction(function () use ($academic, $request, $validated) {

            // image update
            if ($request->hasFile('image')) {
                if ($academic->image) {
                    Storage::delete($academic->image);
                }
                $academic->image = uploadImage($request->file('image'), 'academic/images');
            }

            // basic fields
            $academic->name           = $validated['name'] ?? $academic->name;
            $academic->slug           = $validated['slug'] ?? $academic->slug;
            $academic->category_id           = $validated['category_id'] ?? $academic->category_id;
            $academic->categories     = $validated['categories'] ?? $academic->categories;
            $academic->syllabus       = $validated['syllabus'] ?? $academic->syllabus;
            $academic->pre_requisites = $validated['pre_requisites'] ?? $academic->pre_requisites;

            $academic->save();

            // ✅ courses sync (even if empty → all removed)
            $academic->courses()->sync($request->input('courses', []));

            return $academic->load('courses');
        });

    if ($request->ajax() || $request->wantsJson()) {
        return response()->json([
            'status' => 'success',
            'msg'    => 'Academic updated successfully.',
            'data'   => $academic->fresh('category'),
        ], 200);
    }

    return redirect()
        ->route('academic.index')
        ->with('success', 'Academic updated successfully.');
}

    public function destroy(Request $request, Academic $academic)
    {

        $academic->delete();

        if ($request->ajax()) {
            return response()->json([
                'status'  => 'success',
                'msg'     => 'Academic deleted successfully.',
                'data_id' => $academic->id,
            ], 200);
        }

        return redirect()->route('academic.index')->with('success', 'Academic deleted.');
    }
}
