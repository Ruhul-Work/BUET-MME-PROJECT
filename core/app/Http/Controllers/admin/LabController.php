<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Lab;
use App\Models\LabImage;
use Illuminate\Http\Request;

class LabController extends Controller
{
    public function index()
    {
        return view('backend.modules.labs.index');
    }

    public function listAjax(Request $request)
    {
        $columns   = ['id', 'name', 'description','equipments','safety_protocols','research_highlights', 'image', 'contact', 'created_at'];
        $draw      = (int) $request->input('draw', 0);
        $start     = (int) $request->input('start', 0);
        $length    = (int) $request->input('length', 10);
        $orderIdx  = (int) $request->input('order.0.column', 0);
        $orderDir  = strtolower($request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $searchVal = trim((string) $request->input('search.value', ''));

        $base = Lab::query()->select(['id', 'name', 'description','equipments','safety_protocols','research_highlights', 'image', 'contact', 'created_at']);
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
        foreach ($rows as $lab) {
            $imageCol = '';

            $nameCol = '<strong>' . e($lab->name) . '</strong>';


            $images = LabImage::where('lab_id', $lab->id)->pluck('image');
            if (!empty($images)) {
                foreach ($images as $image) {

                    $imageUrl = image($image);
                    $imageCol .= '<img src="' . $imageUrl . '" alt="' . e($lab->name) . '" class="w-50-px h-50-px rounded-circle object-fit-cover">';
                }
            }


            $actions = '<div class="d-inline-flex justify-content-end gap-1 w-100">
            <a href="' . route('lab.edit', $lab->id) . '"
               class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
               bg-success-focus text-success-main "
               data-size="lg"
               data-onsuccess="labIndex.onSaved"
               title="Edit">
               <iconify-icon icon="lucide:edit"></iconify-icon>
            </a>

            <a href="#"
               class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
               bg-danger-focus text-danger-main btn-lab-delete"
               data-id="' . $lab->id . '"
               data-url="' . route('lab.destroy', $lab->id) . '"
               title="Delete">
               <iconify-icon icon="mdi:delete"></iconify-icon>
            </a>
        </div>';

            $data[] = [
                $lab->id,
                $nameCol,
                $lab->description,
                $lab->equipments,
                $lab->safety_protocols,
                $lab->research_highlights,
                $imageCol,
                $lab->contact,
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

        return view('backend.modules.labs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string',
            'description' => 'nullable|string',
            'equipments'  => 'nullable|string',
            'safety_protocols' => 'nullable|string',
            'research_highlights' => 'nullable|string',
            'contact' => 'nullable|string',
            'images' => 'required|array|max:5',   // max 5 images
            'images.*' => 'image|mimes:jpg,jpeg,png|max:2048',

        ]);

        $data = [
            'name'        => ucwords($validated['name']),
            'description' => $validated['description'],
            'equipments' => $validated['equipments'] ?? null,
            'safety_protocols' => $validated['safety_protocols']?? null,
            'research_highlights' => $validated['research_highlights'] ?? null,
            'contact' => $validated['contact'] ?? null,

        ];

        // Create Lab
        $lab = Lab::create($data);

        //  $imagePath = [];
        foreach ($request->file('images') as $image) {
            $imagePath = uploadImage($image, 'lab/images');
            LabImage::create([
                'lab_id' => $lab->id,
                'image' => $imagePath
            ]);
        }

        return response()->json([
            'status' => 'success',
            'msg'    => 'Lab created successfully.',
            'data'   => $lab,
        ], 201);
    }

    public function edit(Request $request, Lab $lab)
    {

        return view('backend.modules.labs.edit', compact('lab'));
    }

    public function update(Request $request, Lab $lab)
    {

        $validated = $request->validate([
            'name'        => 'required|string|max:191',
            'description' => 'nullable|string',
            'equipments' => 'nullable|string',
            'safety_protocols' => 'nullable|string',
            'research_highlights' => 'nullable|string',
            'contact' => 'nullable|string',
            'images' => 'nullable|array|max:5',   // max 5 images
            'images.*' => 'image|mimes:jpg,jpeg,png|max:2048',
            'removed_images' => 'nullable|array',
            'removed_images.*' => 'integer',


        ]);

        $data = [
            'name'        => ucwords($validated['name']),
            'description' => $validated['description'],
            'equipments' => $validated['equipments']?? null,
            'safety_protocols' => $validated['safety_protocols']?? null,
            'research_highlights' => $validated['research_highlights']?? null,
             'contact' => $validated['contact'] ?? null,


        ];


        $lab->update($data);
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {

                $imagePath = uploadImage($image, 'lab/images');
                LabImage::create([
                    'lab_id' => $lab->id,
                    'image' => $imagePath
                ]);
            }
        }
        if ($request->removed_images) {
            foreach ($request->removed_images as $image) {
                $img = LabImage::where('id', $image)->first();
                if ($img->image) {
                    unlink($img->image);
                }

                $img->delete();
            }
        }

        return response()->json([
            'status' => 'success',
            'msg'    => 'Lab updated successfully.',
            'data'   => $lab,
        ], 200);
    }

    public function destroy(Request $request, Lab $lab)
    {
        // delete image
        if (! empty($lab->image) && file_exists(($lab->image))) {
            unlink(($lab->image));
        }

        $lab->delete();

        if ($request->ajax()) {
            return response()->json([
                'status'  => 'success',
                'msg'     => 'Lab deleted successfully.',
                'data_id' => $lab->id,
            ]);
        }

        return redirect()->route('lab.index')->with('Success', 'Lab deleted.');
    }
}
