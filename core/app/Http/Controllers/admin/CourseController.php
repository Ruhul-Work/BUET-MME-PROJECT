<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    public function index()
    {
        return view('backend.modules.course.index');
    }

    public function listAjax(Request $request)
    {

        $columns   = ['id', 'title', 'program_type', 'course_category_id','level', 'term', 'course_code', 'credit', 'description', 'slug', 'created_at'];
        $draw      = (int) $request->input('draw');
        $start     = (int) $request->input('start', 0);
        $length    = (int) $request->input('length', 10);
        $orderIdx  = (int) $request->input('order.0.column', 0);
        $orderDir  = strtolower($request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $searchVal = trim($request->input('search.value', ''));

        $base = Course::query()->select([
            'id',
            //'subject_type',
            'title',
            'program_type',
            'course_category_id',
            'level',
            'term',
            'course_code',
            'credit',
            'description',
            'slug',
            'created_at',
        ]);
        $total = (clone $base)->count();

        if ($searchVal !== '') {
            $base->where(function ($q) use ($searchVal) {
                $q->where('title', 'like', "%{$searchVal}%")
                    ->orWhere('course_code', 'like', "%{$searchVal}%")
                    ->orWhere('program_type', 'like', "%{$searchVal}%")
                    ->orWhere('description', 'like', "%{$searchVal}%")
                    ->orWhere('slug', 'like', "%{$searchVal}%");
            });
        }

        $filtered = (clone $base)->count();

        $orderCol = $columns[$orderIdx] ?? 'id';

        $rows = $base->orderBy($orderCol, $orderDir)
            ->skip($start)->take($length)->get();

        $data = [];
        foreach ($rows as $course) {

            //$subCol = '<strong>' . e($course->subject_type);

            $titleCol = '<strong>' . e($course->title);
            $slugCol  = '</strong>' . e($course->slug ?? '—');

            $programBadge = $course->program_type
                ? '<span class="badge text-sm fw-semibold bg-dark-info-gradient px-12 py-6 radius-4 text-white">'
                . e($course->program_type) . '</span>'
                : '<span class="text-muted">—</span>';

            $level = e($course->level ?? '—');
            $term = e($course->term ?? '—');


            $creditCol = e($course->credit ?? '—');
            $codeCol   = e($course->course_code ?? '—');

            $desc = $course->description ? e(Str::limit($course->description, 80)) : '—';

            $actions = '<div class="d-inline-flex justify-content-end gap-1 w-100">
            <a href="#"
               class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
               bg-success-focus text-success-main AjaxModal"
               data-ajax-modal="' . route('program.courses.editModal', $course->id) . '"
               data-size="lg"
               data-onsuccess="CoursesIndex.onSaved"
               title="Edit">
               <iconify-icon icon="lucide:edit"></iconify-icon>
            </a>

            <a href="#"
               class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
               bg-danger-focus text-danger-main btn-course-delete"
               data-id="' . $course->id . '"
               data-url="' . route('program.courses.destroy', $course->id) . '"
               title="Delete">
               <iconify-icon icon="mdi:delete"></iconify-icon>
            </a>
        </div>';

            $data[] = [
                $course->id,
                // $subCol,
                $titleCol,
                $slugCol,
                $programBadge,
                $course->courseCategory->name,
                $level,
                $term,
                $codeCol,
                $creditCol,
                $desc,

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

    //optional for check slug
    public function checkSlug(Request $request)
    {
        $slug = trim($request->input('slug', ''));
        $id   = $request->input('id');

        if ($slug === '' && $request->filled('title')) {
            $slug = Str::slug($request->input('title'));
        }

        if ($slug === '') {
            return response()->json(['unique' => false, 'message' => 'Slug is empty', 'suggestion' => '']);
        }

        $query = Course::where('slug', $slug);
        if ($id) {
            $query->where('id', '!=', $id);
        }

        $exists = $query->exists();

        if (! $exists) {
            return response()->json(['unique' => true]);
        }

        $base = $slug;
        $i    = 1;
        do {
            $suggestion = $base . '-' . $i;
            $i++;
        } while (Course::where('slug', $suggestion)->exists());

        return response()->json([
            'unique'     => false,
            'suggestion' => $suggestion,
        ]);
    }
    public function createModal(Request $request)
    {

        return view('backend.modules.course.create_modal');
    }

    public function store(Request $request)
    {
        $maxLevel = 4; // or 6 if you use 12-semester system for levels
        $maxTerm  = 2; // typical semester system

        $validated = $request->validate([
            'title'        => 'required|string|max:191',
            'slug'         => 'nullable|string|max:191',
            'program_type' => 'nullable|string|in:graduate,undergraduate,postgraduate,certification',
            'course_category_id' => 'nullable|integer',
            'course_code'  => 'nullable|string|max:50',
            'credit'       => 'nullable|numeric',
            'description'  => 'nullable|string',
            'level'        => "nullable|integer|min:1|max:$maxLevel",
            'term'         => "nullable|integer|min:1|max:$maxTerm",
            //'subject_type' => 'nullable|in:theory,sessional,both',
        ]);

        $slug = isset($validated['slug']) && trim($validated['slug']) !== ''
            ? Str::slug($validated['slug'])
            : Str::slug($validated['title']);

        $baseSlug = $slug;
        $i        = 1;
        while (Course::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $i++;
        }

        // map to booleans subject_type
        // $isTheory = in_array($request->input('subject_type'), ['theory', 'both']);
        // $isSessional = in_array($request->input('subject_type'), ['sessional', 'both']);


        $course               = new Course();
        $course->title        = $validated['title'];
        $course->slug         = $slug;
        $course->program_type = $validated['program_type'] ?? null;
        $course->course_category_id = $validated['course_category_id'] ?? null;
        $course->course_code  = $validated['course_code'];
        $course->credit       = $validated['credit'];
        $course->description  = $validated['description'] ?? null;
        $course->level  = $validated['level'] ?? null;
        $course->term  = $validated['term'] ?? null;
        //$course->subject_type  = $validated['subject_type'] ?? null;
        //$course->subject_type  = $isTheory ?? $isSessional ?? null;
        //$course->subject_type = $isSessional ?? null;


        $course->save();

        return response()->json([
            'status' => 'success',
            'msg'    => 'Course created successfully.',
            'data'   => $course,
            'slug'   => $slug,
        ], 201);
    }

    public function editModal(Request $request, Course $course)
    {

        return view('backend.modules.course.edit_modal', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $maxLevel = 4; // or 6 if you use 12-semester system for levels
        $maxTerm  = 2; // typical semester system

        $validated = $request->validate([
            'title'        => 'required|string|max:191',
            'slug'         => 'nullable|string|max:191',
            'program_type' => 'nullable|string|in:graduate,undergraduate,postgraduate,certification',
            'course_category_id' => 'nullable|integer',
            'course_code'  => 'nullable|string|max:50',
            'credit'       => 'nullable|numeric',
            'description'  => 'nullable|string',
            'level'        => "nullable|integer|min:1|max:$maxLevel",
            'term'         => "nullable|integer|min:1|max:$maxTerm",
            'subject_type' => 'nullable|in:theory,sessional,both',
        ]);

        $slug = (isset($validated['slug']) && trim($validated['slug']) !== '')
            ? Str::slug($validated['slug'])
            : Str::slug($validated['title']);

        $baseSlug = $slug;
        $i        = 1;
        while (Course::where('slug', $slug)->where('id', '!=', $course->id)->exists()) {
            $slug = $baseSlug . '-' . $i++;
        }

        // map to booleans
        // $isTheory = in_array($request->input('subject_type'), ['theory', 'both']);
        // $isSessional = in_array($request->input('subject_type'), ['sessional', 'both']);

        $programType = array_key_exists('program_type', $validated)
            ? $validated['program_type']
            : $course->program_type;

        $course->title        = $validated['title'];
        $course->slug         = $slug;
        $course->program_type = $programType;
        $course->course_category_id =  $validated['course_category_id'];
        $course->course_code  = $validated['course_code'];
        $course->credit       = $validated['credit'];
        $course->description  = $validated['description'] ?? $course->description;
        $course->level  = $validated['level'] ?? $course->level;
        $course->term  = $validated['term'] ?? $course->term;
        //$course->subject_type  = $validated['subject_type'] ?? $course->subject_type;
        //$course->subject_type  = $isTheory ?? $isSessional ?? null;
        //$course->subject_type = $isSessional ?? null;

        $course->save();

        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'msg'    => 'Course updated successfully.',
                'data'   => $course,
                'slug'   => $slug,
            ], 200);
        }

        return redirect()->route('program.courses.index')->with('success', 'Course updated.');
    }

    public function destroy(Request $request, Course $course)
    {

        $course->delete();

        if ($request->ajax()) {
            return response()->json([
                'status'  => 'success',
                'msg'     => 'Course deleted successfully.',
                'data_id' => $course->id,
            ], 200);
        }

        return redirect()->route('program.courses.index')->with('success', 'Course deleted.');
    }
}
