<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\CourseCategory;
use Illuminate\Http\Request;

class CourseCategoryController extends Controller
{
    public function index()
    {
        return view('backend.modules.course_categories.index');
    }


    public function listAjax(Request $request)
    {
        $columns   = ['id', 'name', 'created_at'];
        $draw      = (int) $request->input('draw', 0);
        $start     = (int) $request->input('start', 0);
        $length    = (int) $request->input('length', 10);
        $orderIdx  = (int) $request->input('order.0.column', 0);
        $orderDir  = strtolower($request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $searchVal = trim((string) $request->input('search.value', ''));

        $base = CourseCategory::query()->select(['id', 'name', 'created_at']);
        $total = (clone $base)->count();

        if ($searchVal !== '') {
            $base->where(function ($q) use ($searchVal) {
                $q->where('name', 'like', "%{$searchVal}%");
            });
        }

        $filtered = (clone $base)->count();

        $orderCol = $columns[$orderIdx] ?? 'id';

        $rows = $base->orderBy($orderCol, $orderDir)
            ->skip($start)->take($length)->get();

        $data = [];
        foreach ($rows as $courseCategory) {

            $nameCol = '<strong>' . e($courseCategory->name) . '</strong>';


            $actions = '<div class="d-inline-flex justify-content-end gap-1 w-100">
            <a href="#"
               class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
               bg-success-focus text-success-main AjaxModal"
               data-ajax-modal="' . route('program.courseCategories.editModal', $courseCategory->id) . '"
               data-size="lg"
               data-onsuccess="courseCategoryIndex.onSaved"
               title="Edit">
               <iconify-icon icon="lucide:edit"></iconify-icon>
            </a>

            <a href="#"
               class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
               bg-danger-focus text-danger-main btn-courseCategory-delete"
               data-id="' . $courseCategory->id . '"
               data-url="' . route('program.courseCategories.destroy', $courseCategory->id) . '"
               title="Delete">
               <iconify-icon icon="mdi:delete"></iconify-icon>
            </a>
        </div>';


            $data[] = [
                $courseCategory->id,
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

        return view('backend.modules.course_categories.create_modal');
    }

    public function store(Request $request)
    {
        // dd($request->all());

        $validated = $request->validate([
            'name'        => 'required|string|max:191',
           

        ]);

      

        $data = [
            'name'        => ucwords($validated['name']),
       

        ];

        // Create Download
        $courseCategory = courseCategory::create($data);

        return response()->json([
            'status' => 'success',
            'msg'    => 'Course Category created successfully.',
            'data'   => $courseCategory,
        ], 201);
    }

    public function editModal(Request $request, CourseCategory $courseCategory)
    {

        return view('backend.modules.course_categories.edit_modal', compact('courseCategory'));
    }



    public function update(Request $request, CourseCategory $courseCategory)
    {

        $validated = $request->validate([
            'name'        => 'required|string|max:191',
       
        ]);

        $data = [
            'name'        => ucwords($validated['name']),
        ];

       
        $courseCategory->update($data);

        return response()->json([
            'status' => 'success',
            'msg'    => 'Course Category updated successfully.',
            'data'   => $courseCategory,
        ], 200);
    }

    public function destroy(Request $request, CourseCategory $courseCategory)
    {
       
        $courseCategory->delete();

            return response()->json([
            'status' => 'success',
            'msg'    => 'Course Category Deleted successfully.',
            
        ], 200);
    
    }

    public function select2(Request $r)
    {

        $q = trim($r->input('q', ''));
        $type = $r->type;
        $base = CourseCategory::query();


        if ($q !== '') {
            $base->where(function ($x) use ($q) {
                $x->where('name', 'like', "%{$q}%");
            });
        }

        $items = $base->orderBy('id', 'desc')
            ->limit(20)->get(['id', 'name']);


        return response()->json([
            'results' => $items->map(fn($t) => [
                'id'   => $t->id,
                'text' => $t->name
            ])
        ]);
    }
}
