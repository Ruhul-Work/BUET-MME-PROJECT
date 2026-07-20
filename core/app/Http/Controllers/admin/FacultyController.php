<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Faculty;
use App\Models\FacultyDesignation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

use Illuminate\Support\Facades\File;

class FacultyController extends Controller
{
    public function index()
    {
        return view('backend.modules.faculty.index');
    }

    public function listAjax(Request $request)
    {
        $columns   = ['id', 'name', 'email', 'phone', 'address', 'education', 'faculty_designation_id', 'biography', 'courses', 'research_interest', 'project', 'publication', 'image'];
        $draw      = (int) $request->input('draw');
        $start     = (int) $request->input('start', 0);
        $length    = (int) $request->input('length', 10);
        $orderIdx  = (int) $request->input('order.0.column', 0);
        $orderDir  = strtolower($request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $searchVal = trim($request->input('search.value', ''));

        // base query
        $base = Faculty::query()
            ->select(['id', 'name', 'email', 'phone', 'address', 'education', 'faculty_designation_id', 'biography', 'courses', 'research_interest', 'project', 'publication', 'image', 'sort_order', 'on_leave']);

        $total = (clone $base)->count();

        // search
        if ($searchVal !== '') {
            $base->where(function ($q) use ($searchVal) {
                $q->where('name', 'like', "%{$searchVal}%")
                    ->orWhere('email', 'like', "%{$searchVal}%")
                    ->orWhere('phone', 'like', "%{$searchVal}%")
                     ->orWhere('address', 'like', "%{$searchVal}%")
                    ->orWhere('education', 'like', "%{$searchVal}%")
                    ->orWhere('designation', 'like', "%{$searchVal}%")
                    ->orWhere('biography', 'like', "%{$searchVal}%")
                    ->orWhere('courses', 'like', "%{$searchVal}%")
                    ->orWhere('research_interest', 'like', "%{$searchVal}%")
                    ->orWhere('project', 'like', "%{$searchVal}%")
                    ->orWhere('publication', 'like', "%{$searchVal}%");
            });
        }

        $filtered = (clone $base)->count();

        $orderCol = $columns[$orderIdx] ?? 'id';

        $rows = $base->orderBy($orderCol, $orderDir)
            ->skip($start)->take($length)->get();

        $data = [];
        foreach ($rows as $faculty) {
           $nameCol = '<strong>' . e($faculty->name) . '</strong><br>'
    . '<small class="text-muted">Email: ' . e($faculty->email ?? '—') . '</small><br>'
    . '<small class="text-muted">Phone: ' . e($faculty->phone ?? '—') . '</small><br>'
    . '<small class="text-muted">Office Address: ' . e($faculty->address ?? '—') . '</small>';

                
            // $address = Str::limit(strip_tags($faculty->address ?? '—'), 20, '...');

            $education  = e($faculty->education ?? '—');
             $designation = e(optional($faculty->designation)->designation_name ?? '—');

            $bioCol = Str::limit(strip_tags($faculty->biography ?? '—'), 50, '...');

            // course start
            //$courses = e($faculty->courses ?? '—');
            $ids = json_decode($faculty->courses ?? '[]', true);
            $courses = Course::whereIn('id', $ids)
                ->pluck('title')
                ->implode(', ');
            $courses = $courses ?: '—';
            // course end

            $researchInterest = $faculty->research_interest;

            $project = Str::limit(strip_tags($faculty->project ?? '—'), 50, '...');
            $publication = Str::limit(strip_tags($faculty->publication ?? '—'), 50, '...');


            $imageCol = '—';
            if (!empty($faculty->image)) {
                $imageUrl = function_exists('image') ? image($faculty->image) : asset($faculty->image);
                $imageCol = '<img src="' . e($imageUrl) . '" alt="' . e($faculty->name) . '" class="w-50-px h-50-px object-fit-cover">';
            }

            $editUrl   = route('faculty.edit', $faculty->id);
            $deleteUrl = route('faculty.destroy', $faculty->id);

            $actions = '<div class="d-inline-flex justify-content-end gap-1 w-100">
            <a href="' . $editUrl . '"
                class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
                bg-success-focus text-success-main"
                title="Edit">
                <iconify-icon icon="lucide:edit"></iconify-icon>
            </a>

            <a href="#"
                class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
                bg-danger-focus text-danger-main btn-faculty-delete"
                data-id="' . $faculty->id . '"
                data-url="' . $deleteUrl . '"
                title="Delete">
                <iconify-icon icon="mdi:delete"></iconify-icon>
            </a>
        </div>';

            $data[] = [
                $faculty->id,
                $nameCol,
                //  $address,
                $education,
                $designation,
                $faculty->sort_order ?? 0,
                $faculty->on_leave ? '<span class="badge text-sm fw-semibold bg-dark-danger-gradient px-12 py-6 radius-4 text-white">On Leave</span>' : '<span class="badge text-sm fw-semibold bg-dark-success-gradient px-12 py-6 radius-4 text-white">Active</span>',
                $bioCol,
                $courses,
                $researchInterest,
                $project,
                $publication,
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

    public function create()
    {
        $courses = Course::select('id', 'title', 'credit')->orderBy('title')->get();
        $selectedCourses = old('courses', []);
        $designations = FacultyDesignation::all();
        return view('backend.modules.faculty.create', compact('courses', 'selectedCourses','designations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'              => 'nullable',
            'email'             => 'nullable|email',
            'phone'             => 'nullable',
                'address'           => 'nullable',
            'education'         => 'nullable',
            'faculty_designation_id'       => 'nullable',
            'biography'         => 'nullable',
            'courses'           => 'nullable|array',
            'courses.*'         => 'exists:courses,id',
            'research_interest' => 'nullable',
            'project'           => 'nullable',
            'publication'       => 'nullable',
            'image'             => 'nullable|image|mimes:jpg,png,jpeg',
            'facebook'          => 'nullable',
            'linkedin'          => 'nullable',
            'google_scholar'    => 'nullable',
            'researchgate'      => 'nullable',
            'on_leave'          => 'nullable|boolean',
            'sort_order'        => 'nullable|numeric',
        ]);

        $faculty = DB::transaction(function () use ($validated, $request) {

            $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = uploadImage($request->file('image'), 'faculty/images');
            }

            $faculty = new Faculty();
            $faculty->name              = $validated['name'] ?? null;
            $faculty->email             = $validated['email'] ?? null;
            $faculty->phone             = $validated['phone'] ?? null;
            $faculty->address             = $validated['address'] ?? null;
            $faculty->education         = $validated['education'] ?? null;
            $faculty->faculty_designation_id       = $validated['faculty_designation_id'] ?? null;
            $faculty->biography         = $validated['biography'] ?? null;
            $faculty->research_interest = $validated['research_interest'] ?? null;
            $faculty->project           = $validated['project'] ?? null;
            $faculty->publication       = $validated['publication'] ?? null;
            $faculty->image             = $imagePath ?? null;
            $faculty->facebook          = $validated['facebook'] ?? null;
            $faculty->linkedin          = $validated['linkedin'] ?? null;
            $faculty->google_scholar    = $validated['google_scholar'] ?? null;
            $faculty->researchgate      = $validated['researchgate'] ?? null;
            $faculty->on_leave          = $request->has('on_leave') ? 1 : 0;
            $faculty->sort_order        = $validated['sort_order'] ?? 0;

            if (!empty($validated['courses'])) {
                $faculty->courses = json_encode(array_values($validated['courses']));
            } else {
                $faculty->courses = null;
            }

            $faculty->save();

            if (!empty($validated['courses'])) {
                $faculty->courses()->sync($validated['courses']);
            }

            return $faculty->load('courses');
        });

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'msg'    => 'Faculty created successfully.',
                'data'   => $faculty,
            ], 201);
        }

        return redirect()->route('faculty.index')->with('success', 'Faculty created successfully.');
    }

    public function edit($id)
    {
        $courses = Course::select('id', 'title', 'credit')->orderBy('title')->get();
        $faculty = Faculty::with('courses')->findOrFail($id);
        $designations = FacultyDesignation::all();
        // in controller edit()
        $dbSelected = $faculty->courses()->pluck('courses.id')->toArray();
        $selectedCourses = old('courses', $dbSelected);

        return view('backend.modules.faculty.edit', compact('courses', 'faculty', 'selectedCourses','designations'));
    }

    // public function show(Faculty $faculty)
    // {

    //     return response()->json([
    //         'id'                => $faculty->id,
    //         'name'              => $faculty->name,
    //         'email'             => $faculty->email,
    //         'phone'             => $faculty->phone,
    //         'designation'       => $faculty->designation,
    //         'research_interest' => (bool) $faculty->research_interest,
    //         'image_url'         => $faculty->image
    //             ? asset('storage/' . $faculty->image)
    //             : null,
    //     ]);
    // }

    // public function update(Request $request, $id)
    // {
    //     $faculty = Faculty::findOrFail($id);

    //     $validated = $request->validate([
    //         'name'              => 'nullable|string|max:191',
    //         'email'             => 'nullable|email|max:191',
    //         'phone'             => 'nullable|string|max:50',
    //         'education'         => 'nullable|string|max:100',
    //         'designation'       => 'nullable|string|max:191',
    //         'research_interest' => 'nullable|string|max:255',
    //         'image'             => 'nullable|image|mimes:jpg,png,jpeg|max:4096',
    //     ]);

    //     $imagePath = $faculty->image;

    //     if ($request->hasFile('image')) {

    //         if (!empty($faculty->image) && file_exists(public_path($faculty->image))) {
    //             @unlink(public_path($faculty->image));
    //         }


    //         $imagePath = uploadImage($request->file('image'), 'faculty/images');
    //     }

    //     $faculty->name              = $validated['name'] ?? null;
    //     $faculty->email             = $validated['email'] ?? null;
    //     $faculty->phone             = $validated['phone'] ?? null;
    //     $faculty->education         = $validated['education'] ?? null;
    //     $faculty->designation       = $validated['designation'] ?? null;
    //     $faculty->research_interest = $validated['research_interest'] ?? null;
    //     $faculty->image             = $imagePath;


    //     $faculty->save();

    //     if ($request->ajax() || $request->wantsJson()) {
    //         return response()->json([
    //             'status' => 'success',
    //             'msg'    => 'Faculty updated successfully.',
    //             'data'   => $faculty,
    //             'image'  => $imagePath,
    //         ], 200);
    //     }

    //     return redirect()
    //         ->route('faculty.index')
    //         ->with('success', 'Faculty updated successfully.');
    // }

    public function update(Request $request, $id)
    {
        $faculty = Faculty::findOrFail($id);

        $validated = $request->validate([
            'name'              => 'nullable',
            'email'             => 'nullable|email',
            'phone'             => 'nullable',
              'address'           => 'nullable',
            'education'         => 'nullable',
            'faculty_designation_id'       => 'nullable',
            'biography'         => 'nullable',
            'courses'           => 'nullable|array',
            'courses.*'         => 'exists:courses,id',
            'research_interest' => 'nullable',
            'project'           => 'nullable',
            'publication'       => 'nullable',
            'image'             => 'nullable|mimes:jpg,png,jpeg',
            'facebook'          => 'nullable',
            'linkedin'          => 'nullable',
            'google_scholar'    => 'nullable',
            'researchgate'      => 'nullable',
            'on_leave'          => 'nullable|boolean',
            'sort_order'        => 'nullable|numeric',
        ]);

        $faculty = DB::transaction(function () use ($validated, $request, $faculty) {

            if ($request->hasFile('image')) {
                $newPath = uploadImage($request->file('image'), 'faculty/images');
                // delete old image if exists and it's a path we can remove
                if ($faculty->image) {
                    try {
                        Storage::delete($faculty->image);
                    } catch (\Throwable $e) {
                    }
                }

                $faculty->image = $newPath;
            }

            $faculty->name              = $validated['name'] ?? $faculty->name;
            $faculty->email             = $validated['email'] ?? $faculty->email;
            $faculty->phone             = $validated['phone'] ?? $faculty->phone;
              $faculty->address             = $validated['address'] ?? $faculty->address;
            $faculty->education         = $validated['education'] ?? $faculty->education;
            $faculty->faculty_designation_id       = $validated['faculty_designation_id'] ?? $faculty->faculty_designation_id;
            $faculty->biography         = $validated['biography'] ?? $faculty->biography;
            $faculty->research_interest = $validated['research_interest'] ?? $faculty->research_interest;
            $faculty->project           = $validated['project'] ?? $faculty->project;
            $faculty->publication       = $validated['publication'] ?? $faculty->publication;

            // Social media fields: empty string submitted = intentionally cleared → save null
            $faculty->facebook       = array_key_exists('facebook', $validated)
                ? (empty($validated['facebook']) ? null : $validated['facebook'])
                : $faculty->facebook;
            $faculty->linkedin       = array_key_exists('linkedin', $validated)
                ? (empty($validated['linkedin']) ? null : $validated['linkedin'])
                : $faculty->linkedin;
            $faculty->google_scholar = array_key_exists('google_scholar', $validated)
                ? (empty($validated['google_scholar']) ? null : $validated['google_scholar'])
                : $faculty->google_scholar;
            $faculty->researchgate   = array_key_exists('researchgate', $validated)
                ? (empty($validated['researchgate']) ? null : $validated['researchgate'])
                : $faculty->researchgate;
            $faculty->on_leave       = $request->has('on_leave') ? 1 : 0;
            $faculty->sort_order     = $validated['sort_order'] ?? $faculty->sort_order;


            if (array_key_exists('courses', $validated)) {

                if (!empty($validated['courses'])) {
                    $faculty->courses = json_encode(array_values($validated['courses']));
                } else {
                    $faculty->courses = null;
                }
            }

            $faculty->save();

            if (array_key_exists('courses', $validated)) {
                $faculty->courses()->sync($validated['courses'] ?? []);
            }

            return $faculty->load('courses');
        });

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'msg'    => 'Faculty updated successfully.',
                'data'   => $faculty,
            ], 200);
        }

        return redirect()->route('faculty.index')->with('success', 'Faculty updated successfully.');
    }


    public function destroy(Request $request, Faculty $faculty)
    {

        $faculty->delete();

        if ($request->ajax()) {
            return response()->json([
                'status'  => 'success',
                'msg'     => 'Faculty deleted successfully.',
                'data_id' => $faculty->id,
            ], 200);
        }

        return redirect()->route('faculty.index')->with('success', 'Faculty deleted.');
    }
}
