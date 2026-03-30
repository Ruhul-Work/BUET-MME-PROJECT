<?php
namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function index()
    {
        return view('backend.modules.staffs.index');
    }

    public function listAjax(Request $request)
    {
        $columns   = ['id', 'name', 'designation', 'phone', 'image', 'created_at'];
        $draw      = (int) $request->input('draw', 0);
        $start     = (int) $request->input('start', 0);
        $length    = (int) $request->input('length', 10);
        $orderIdx  = (int) $request->input('order.0.column', 0);
        $orderDir  = strtolower($request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $searchVal = trim((string) $request->input('search.value', ''));

        $base = Staff::query()->select([
            'id', 'name', 'designation', 'phone', 'image', 'created_at',
        ]);
        $total = (clone $base)->count();

        if ($searchVal !== '') {
            $base->where(function ($q) use ($searchVal) {
                $q->where('name', 'like', "%{$searchVal}%")
                    ->orWhere('phone', 'like', "%{$searchVal}%")
                    ->orWhere('designation', 'like', "%{$searchVal}%");
            });
        }

        $filtered = (clone $base)->count();

        $orderCol = $columns[$orderIdx] ?? 'id';

        $rows = $base->orderBy($orderCol, $orderDir)
            ->skip($start)->take($length)->get();

        $data = [];
        foreach ($rows as $staff) {

            $nameCol = '<strong>' . e($staff->name) . '</strong>';

            $designationCol = $staff->designation
                ? '<span class="badge text-sm fw-semibold bg-dark-info-gradient px-12 py-6 radius-4 text-white">'
            . e($staff->designation) . '</span>'
                : '<span class="text-muted">—</span>';

            $phoneCol = e($staff->phone ?? '—');

            $imageCol = '—';
            if ($staff->image) {

                $imageUrl = image($staff->image);
                $imageCol = '<img src="' . $imageUrl . '" alt="' . e($staff->name) . '" class="w-50-px h-50-px rounded-circle object-fit-cover">';
            }

            $actions = '<div class="d-inline-flex justify-content-end gap-1 w-100">
            <a href="#"
               class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
               bg-success-focus text-success-main AjaxModal"
               data-ajax-modal="' . route('staff.editModal', $staff->id) . '"
               data-size="lg"
               data-onsuccess="StaffIndex.onSaved"
               title="Edit">
               <iconify-icon icon="lucide:edit"></iconify-icon>
            </a>

            <a href="#"
               class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
               bg-danger-focus text-danger-main btn-staff-delete"
               data-id="' . $staff->id . '"
               data-url="' . route('staff.destroy', $staff->id) . '"
               title="Delete">
               <iconify-icon icon="mdi:delete"></iconify-icon>
            </a>
        </div>';

            $data[] = [
                $staff->id,
                $nameCol,
                $designationCol,
                $phoneCol,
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

    public function createModal()
    {

        return view('backend.modules.staffs.create_modal');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:191',
            'designation' => 'required|string|max:191',
            'phone'       => 'nullable|string|max:50',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = uploadImage($request->file('image'), 'staff/images');

        $data = [
            'name'        => $validated['name'],
            'designation' => $validated['designation'],
            'phone'       => $validated['phone'] ?? null,
            'image'       => $imagePath ?? null,
        ];

        // Create staff
        $staff = Staff::create($data);

        return response()->json([
            'status' => 'success',
            'msg'    => 'Staff created successfully.',
            'data'   => $staff,
        ], 201);
    }

    public function editModal(Request $request, Staff $staff)
    {

        return view('backend.modules.staffs.edit_modal', compact('staff'));
    }

    // public function update(Request $request, Staff $staff)
    // {
    //     $validated = $request->validate([
    //         'name'        => 'required|string|max:191',
    //         'designation' => 'required|string|max:191',
    //         'phone'       => 'nullable|string|max:50',
    //         'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    //     ]);

    //     $data = [
    //         'name'        => $validated['name'],
    //         'designation' => $validated['designation'],
    //         'phone'       => $validated['phone'] ?? null,
    //     ];

    //     // If new image provided, upload new and delete old
    //     if ($request->hasFile('image')) {
    //         // upload new image
    //         $newImage = uploadImage($request->file('image'), 'staff/images');

    //         // delete old image if exists
    //         if (! empty($staff->image) && file_exists(public_path($staff->image))) {
    //             @unlink(public_path($staff->image));
    //         }

    //         $data['image'] = $newImage;
    //     }

    //     // Update staff record
    //     $staff->update($data);

    //     return response()->json([
    //         'status' => 'success',
    //         'msg'    => 'Staff updated successfully.',
    //         'data'   => $staff,
    //     ], 200);
    // }

    public function update(Request $request, Staff $staff)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:191',
            'designation' => 'required|string|max:191',
            'phone'       => 'nullable|string|max:50',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = [
            'name'        => $validated['name'],
            'designation' => $validated['designation'],
            'phone'       => $validated['phone'] ?? null,
        ];

        if ($request->hasFile('image')) {

            $newImage = uploadImage($request->file('image'), 'staff/images');

            if (! empty($staff->image) && file_exists(public_path($staff->image))) {
                @unlink(public_path($staff->image));
            }

            $data['image'] = $newImage;
        }

        $staff->update($data);

        return response()->json([
            'status' => 'success',
            'msg'    => 'Staff updated successfully.',
            'data'   => $staff,
        ], 200);
    }

    public function destroy(Request $request, Staff $staff)
    {
        // delete image
        if (! empty($staff->image) && file_exists(public_path($staff->image))) {
            @unlink(public_path($staff->image));
        }

        $staff->delete();

        if ($request->ajax()) {
            return response()->json([
                'status'  => 'success',
                'msg'     => 'Staff deleted successfully.',
                'data_id' => $staff->id,
            ]);
        }

        return redirect()->route('staff.index')->with('success', 'Staff deleted.');
    }

}
