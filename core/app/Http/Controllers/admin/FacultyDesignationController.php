<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;
use App\Models\FacultyDesignation;
use Illuminate\Http\Request;

class FacultyDesignationController extends Controller
{

 public function index()
    {
        return view('backend.modules.faculty.designation.index');
    }

    public function listAjax(Request $request)
    {
        $columns   = ['id', 'designation_name', 'created_at'];
        $draw      = (int) $request->input('draw', 0);
        $start     = (int) $request->input('start', 0);
        $length    = (int) $request->input('length', 10);
        $orderIdx  = (int) $request->input('order.0.column', 0);
        $orderDir  = strtolower($request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $searchVal = trim((string) $request->input('search.value', ''));

        $base = FacultyDesignation::query()->select( ['id', 'designation_name', 'created_at']);
        $total = (clone $base)->count();

        if ($searchVal !== '') {
            $base->where(function ($q) use ($searchVal) {
                $q->where('designation_name', 'like', "%{$searchVal}%")
                 ;
            });
        }

           $filtered = (clone $base)->count();

    // ❗Serial হবে ID ascending অনুযায়ী
    $orderCol = $columns[$orderIdx] ?? 'id';

    // Main query
    $rows = $base->orderBy('id', 'asc') // <-- serial always ID ASC
                 ->get();

    // Calculate Serial based on sorted IDs
    $fullSorted = $rows->values();

    // Now apply pagination after sorting
    $paginated = $fullSorted->slice($start, $length);

    $data = [];
    $serial = $start + 1;

        foreach ($rows as $designation) {

            $nameCol = '<strong>' . e($designation->designation_name) . '</strong>';



            $actions = '<div class="d-inline-flex justify-content-end gap-1 w-100">
            <a href="#"
               class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
               bg-success-focus text-success-main AjaxModal"
               data-ajax-modal="' . route('designation.editModal', $designation->id) . '"
               data-size="lg"
               data-onsuccess="designation.onSaved"
               title="Edit">
               <iconify-icon icon="lucide:edit"></iconify-icon>
            </a>

            <a href="#"
               class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
               bg-danger-focus text-danger-main btn-designation-delete"
               data-id="' . $designation->id . '"
               data-url="' . route('designation.destroy', $designation->id) . '"
               title="Delete">
               <iconify-icon icon="mdi:delete"></iconify-icon>
            </a>
        </div>';

            $data[] = [
                $serial++,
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

        return view('backend.modules.faculty.designation.create_modal');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'designation_name'        => 'required',


        ]);



        $data = [
            'designation_name'        => ucwords($validated['designation_name']) ,


        ];

        // Create Designation
        $designation = FacultyDesignation::create($data);

        return response()->json([
            'status' => 'success',
            'msg'    => 'Designation created successfully.',
            'data'   => $designation,
        ], 201);
    }

    public function editModal(Request $request, FacultyDesignation $designation)
    {

        return view('backend.modules.faculty.designation.edit_modal', compact('designation'));
    }


    public function update(Request $request, FacultyDesignation $designation)
    {
        $validated = $request->validate([
            'designation_name'        => 'required',


        ]);

        $data = [
            'designation_name'        => ucwords($validated['designation_name']),


        ];

        $designation->update($data);

        return response()->json([
            'status' => 'success',
            'msg'    => 'Designation updated successfully.',
            'data'   => $designation,
        ], 200);
    }

    public function destroy(Request $request, FacultyDesignation $designation)
    {


        $designation->delete();

        if ($request->ajax()) {
            return response()->json([
                'status'  => 'success',
                'msg'     => 'Designation deleted successfully.',
                'data_id' => $designation->id,
            ]);
        }

        return redirect()->route('designation.index')->with('success', 'Designation deleted.');
    }
  public function select2(Request $r)
    {

        $q = trim($r->input('q', ''));
        $type = $r->type;
        $base = FacultyDesignation::query();


        if ($q !== '') {
            $base->where(function($x) use ($q){
                $x->where('designation_name','like',"%{$q}%")
                ;
            });
        }

        $items = $base->orderBy('id')->orderBy('designation_name')
                      ->limit(20)->get(['id','designation_name']);


        return response()->json([
            'results' => $items->map(fn($t)=>[
                'id'   => $t->id,
                'text' => $t->designation_name
            ])
        ]);
    }


}
