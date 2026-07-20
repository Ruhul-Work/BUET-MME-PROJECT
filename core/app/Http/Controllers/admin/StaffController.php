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
    
    // public function listAjax(Request $request)
    // {
    //     $columns   = ['id', 'name', 'designation', 'phone', 'image', 'created_at'];
    //     $draw      = (int) $request->input('draw', 0);
    //     $start     = (int) $request->input('start', 0);
    //     $length    = (int) $request->input('length', 10);
    //     $orderIdx  = (int) $request->input('order.0.column', 0);
    //     $orderDir  = strtolower($request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
    //     $searchVal = trim((string) $request->input('search.value', ''));

    //     $base = Staff::query()->select([
    //         'id', 'name', 'designation', 'phone', 'image', 'created_at',
    //     ]);
    //     $total = (clone $base)->count();

    //     if ($searchVal !== '') {
    //         $base->where(function ($q) use ($searchVal) {
    //             $q->where('name', 'like', "%{$searchVal}%")
    //                 ->orWhere('phone', 'like', "%{$searchVal}%")
    //                 ->orWhere('designation', 'like', "%{$searchVal}%");
    //         });
    //     }

    //     $filtered = (clone $base)->count();

    //     $orderCol = $columns[$orderIdx] ?? 'id';

    //     $rows = $base->orderBy($orderCol, $orderDir)
    //         ->skip($start)->take($length)->get();

    //     $data = [];
    //     foreach ($rows as $staff) {

    //         $nameCol = '<strong>' . e($staff->name) . '</strong>';

    //         $designationCol = $staff->designation
    //             ? '<span class="badge text-sm fw-semibold bg-dark-info-gradient px-12 py-6 radius-4 text-white">'
    //         . e($staff->designation) . '</span>'
    //             : '<span class="text-muted">—</span>';

    //         $phoneCol = e($staff->phone ?? '—');

    //         $imageCol = '—';
    //         if ($staff->image) {

    //             $imageUrl = image($staff->image);
    //             $imageCol = '<img src="' . $imageUrl . '" alt="' . e($staff->name) . '" class="w-50-px h-50-px rounded-circle object-fit-cover">';
    //         }

    //         $actions = '<div class="d-inline-flex justify-content-end gap-1 w-100">
    //         <a href="#"
    //            class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
    //            bg-success-focus text-success-main AjaxModal"
    //            data-ajax-modal="' . route('staff.editModal', $staff->id) . '"
    //            data-size="lg"
    //            data-onsuccess="StaffIndex.onSaved"
    //            title="Edit">
    //            <iconify-icon icon="lucide:edit"></iconify-icon>
    //         </a>

    //         <a href="#"
    //            class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
    //            bg-danger-focus text-danger-main btn-staff-delete"
    //            data-id="' . $staff->id . '"
    //            data-url="' . route('staff.destroy', $staff->id) . '"
    //            title="Delete">
    //            <iconify-icon icon="mdi:delete"></iconify-icon>
    //         </a>
    //     </div>';

    //         $data[] = [
    //             $staff->id,
    //             $nameCol,
    //             $designationCol,
    //             $phoneCol,
    //             $imageCol,
    //             $actions,
    //         ];
    //     }

    //     return response()->json([
    //         'draw'            => $draw,
    //         'recordsTotal'    => $total,
    //         'recordsFiltered' => $filtered,
    //         'data'            => $data,
    //     ]);
    // }

    public function listAjax(Request $request)
    {
        $columns   = ['id', 'name', 'type', 'education', 'designation', 'phone', 'image'];
        $draw      = (int) $request->input('draw');
        $start     = (int) $request->input('start', 0);
        $length    = (int) $request->input('length', 10);
        $orderIdx  = (int) $request->input('order.0.column', 0);
        $orderDir  = strtolower($request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $searchVal = trim($request->input('search.value', ''));

        // base query
        $base = Staff::query()
            ->select(['id', 'name', 'type', 'education', 'designation', 'phone', 'image']);

        $total = (clone $base)->count();

        // search
        if ($searchVal !== '') {
            $base->where(function ($q) use ($searchVal) {
                $q->where('name', 'like', "%{$searchVal}%")
                    ->orWhere('type', 'like', "%{$searchVal}%")
                    ->orWhere('designation', 'like', "%{$searchVal}%")
                    ->orWhere('phone', 'like', "%{$searchVal}%");
            });
        }

        $filtered = (clone $base)->count();

        $orderCol = $columns[$orderIdx] ?? 'id';

        $rows = $base->orderBy($orderCol, $orderDir)
            ->skip($start)->take($length)->get();

        $data = [];
        foreach ($rows as $staff) {
            $nameCol = '<strong>' . e($staff->name) . '</strong><br>';

            $typeText = e(ucfirst((string) $staff->type));
            $typeBadgeClass = ($staff->type === 'officer') ? 'bg-dark-info-gradient' : 'bg-dark-success-gradient';
            $typeCol  = '<span class="badge text-sm fw-semibold ' . $typeBadgeClass . ' px-12 py-6 radius-4 text-white">' . $typeText . '</span>';

            $education  = e($staff->education ?? '—');

            $designation = e($staff->designation ?? '—');

            $phoneCol = $staff->phone;

            $imageCol = '—';
            if (!empty($staff->image)) {
                $imageUrl = function_exists('image') ? image($staff->image) : asset($staff->image);
                $imageCol = '<img src="' . e($imageUrl) . '" alt="' . e($staff->name) . '" class="w-50-px h-50-px rounded-circle object-fit-cover">';
            }

            $editUrl   = route('staff.edit', $staff->id);
            $deleteUrl = route('staff.destroy', $staff->id);

            $actions = '<div class="d-inline-flex justify-content-end gap-1 w-100">
            <a href="' . $editUrl . '"
                class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
                bg-success-focus text-success-main"
                title="Edit">
                <iconify-icon icon="lucide:edit"></iconify-icon>
            </a>

            <a href="#"
                class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
                bg-danger-focus text-danger-main btn-staff-delete"
                data-id="' . $staff->id . '"
                data-url="' . $deleteUrl . '"
                title="Delete">
                <iconify-icon icon="mdi:delete"></iconify-icon>
            </a>
        </div>';

            $data[] = [
                $staff->id,
                $nameCol,
                $typeCol,
                $education,
                $designation,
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

    public function create()
    {

        return view('backend.modules.staffs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'nullable|string|max:191',
            'type'        => 'required|in:officer,staff',
            'education'   => 'nullable|string|max:191',
            'designation' => 'nullable|string|max:191',
            'phone'       => 'nullable|string|max:50',
            'image'       => 'nullable|image|mimes:jpg,png,jpeg|max:4096',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = uploadImage($request->file('image'), 'staff/images');
        }

        // 3. Create
        $staff = new Staff();
        $staff->name = $validated['name'];
        $staff->type = $validated['type'];
        $staff->education = $validated['education'];
        $staff->designation = $validated['designation'];
        $staff->phone = $validated['phone'] ?? null;
        $staff->image = $imagePath ?? null;
        $staff->save();

        // 4. Respond
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'msg'    => 'Staff created successfully.',
                'data'   => $staff,
                'image'  => $imagePath,
            ], 201);
        }

        return redirect()->route('staff.index')->with('success', 'Staff created successfully.');
    }

    public function edit($id)
    {
        $staff = Staff::findOrFail($id);
        return view('backend.modules.staffs.edit', compact('staff'));
    }

    public function update(Request $request, $id)
    {

        $staff = Staff::findOrFail($id);


        $validated = $request->validate([
            'name'        => 'nullable|string|max:191',
            'type'        => 'required|in:officer,staff',
            'education'   => 'nullable|string|max:191',
            'designation' => 'nullable|string|max:191',
            'phone'       => 'nullable|string|max:50',
            'image'       => 'nullable|image|mimes:jpg,png,jpeg|max:4096',
        ]);

        try {

            $imagePath = $staff->image;

            if ($request->hasFile('image')) {

                if (!empty($staff->image)) {
                    $oldPath = public_path($staff->image);
                    if (file_exists($oldPath)) {
                        @unlink($oldPath);
                    }
                }

                // upload new image using your helper
                $imagePath = uploadImage($request->file('image'), 'staff/images');
            }


            $staff->name = $validated['name'];
            $staff->type = $validated['type'];
            $staff->education = $validated['education'];
            $staff->designation = $validated['designation'];
            $staff->phone = $validated['phone'] ?? null;
            $staff->image = $imagePath ?? null;

            $staff->save();

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status' => 'success',
                    'msg'    => 'Staff updated successfully.',
                    'data'   => $staff,
                    'image'  => $imagePath,
                ], 200);
            }

            return redirect()->route('staff.index')->with('success', 'Staff updated successfully.');
        } catch (\Throwable $th) {
            \Log::error('Staff update failed: ' . $th->getMessage());

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status' => 'error',
                    'msg'    => 'Update failed. Please try again later.'
                ], 500);
            }

            return redirect()->back()->with('error', 'Update failed. Please try again later.');
        }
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
