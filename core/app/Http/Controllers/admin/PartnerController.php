<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PartnerController extends Controller
{
    public function index()
    {
        return view('backend.modules.partners.index');
    }

    public function listAjax(Request $request)
    {
        $columns   = ['id', 'title', 'images', 'link', 'country', 'description'];
        $draw      = (int) $request->input('draw');
        $start     = (int) $request->input('start', 0);
        $length    = (int) $request->input('length', 10);
        $orderIdx  = (int) $request->input('order.0.column', 0);
        $orderDir  = strtolower($request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $searchVal = trim($request->input('search.value', ''));

        // base query
        $base = Partner::query()
            ->select(['id', 'name', 'logo', 'link', 'country', 'description']);

        $total = (clone $base)->count();

        // search
        if ($searchVal !== '') {
            $base->where(function ($q) use ($searchVal) {
                $q->where('name', 'like', "%{$searchVal}%")
                    ->orWhere('link', 'like', "%{$searchVal}%")
                    ->orWhere('description', 'like', "%{$searchVal}%");
            });
        }

        $filtered = (clone $base)->count();

        $orderCol = $columns[$orderIdx] ?? 'id';

        $rows = $base->orderBy($orderCol, $orderDir)
            ->skip($start)->take($length)->get();

        $data = [];
        foreach ($rows as $partner) {
            $nameCol = '<strong>' . e($partner->name) . '</strong><br>';

            $link  = e($partner->link ?? '—');

            $country  = e($partner->country ?? '—');

            $description = Str::limit(strip_tags($partner->description ?? ''), 50, '...');

            $logoCol = '—';
            if (!empty($partner->logo)) {
                $logoUrl = function_exists('image') ? image($partner->logo) : asset($partner->logo);
                $logoCol = '<img src="' . e($logoUrl) . '" alt="' . e($partner->name) . '" class="w-50-px h-50-px rounded-circle object-fit-cover">';
            }

            $editUrl   = route('partners.edit', $partner->id);
            $deleteUrl = route('partners.destroy', $partner->id);

            $actions = '<div class="d-inline-flex justify-content-end gap-1 w-100">
            <a href="' . $editUrl . '"
                class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
                bg-success-focus text-success-main"
                title="Edit">
                <iconify-icon icon="lucide:edit"></iconify-icon>
            </a>

            <a href="#"
                class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
                bg-danger-focus text-danger-main btn-partner-delete"
                data-id="' . $partner->id . '"
                data-url="' . $deleteUrl . '"
                title="Delete">
                <iconify-icon icon="mdi:delete"></iconify-icon>
            </a>
        </div>';

            $data[] = [
                $partner->id,
                $nameCol,
                $logoCol,
                $link,
                $country,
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

        return view('backend.modules.partners.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'nullable',
            'logo'       => 'nullable|image|mimes:jpg,png,jpeg',
            'link'   => 'nullable',
            'country'   => 'nullable',
            'description' => 'nullable',
        ]);

        $imagePath = null;
        if ($request->hasFile('logo')) {
            $imagePath = uploadImage($request->file('logo'), 'partners/logo');
        }

        // 3. Create
        $partner = new Partner();
        $partner->name = $validated['name'];
        $partner->logo = $imagePath ?? null;
        $partner->link = $validated['link'];
        $partner->country = $validated['country'];
        $partner->description = $validated['description'];

        $partner->save();

        // 4. Respond
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'msg'    => 'partner created successfully.',
                'data'   => $partner,
                'image'  => $imagePath,
            ], 201);
        }

        return redirect()->route('partners.index')->with('success', 'Partner created successfully.');
    }

    public function edit($id)
    {
        $partner = Partner::findOrFail($id);

        return view('backend.modules.partners.edit', compact('partner'));
    }

    public function update(Request $request, $id)
    {

        $partner = Partner::findOrFail($id);

        $validated = $request->validate([
            'name'        => 'nullable',
            'logo'        => 'nullable|image|mimes:jpg,png,jpeg',
            'link'        => 'nullable',
            'country'   => 'nullable',
            'description' => 'nullable',
        ]);

        try {

            $imagePath = $partner->logo;

            if ($request->hasFile('logo')) {

                if (!empty($partner->logo)) {
                    $oldPath = public_path($partner->logo);
                    if (file_exists($oldPath)) {
                        @unlink($oldPath);
                    }
                }

                // upload new image using your helper
                $imagePath = uploadImage($request->file('logo'), 'partners/logo');
            }


            $partner->name = $validated['name'];
            $partner->logo = $imagePath ?? null;
            $partner->link = $validated['link'];
            $partner->country = $validated['country'];
            $partner->description = $validated['description'];

            $partner->save();

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status' => 'success',
                    'msg'    => 'Partner updated successfully.',
                    'data'   => $partner,
                    'image'  => $imagePath,
                ], 200);
            }

            return redirect()->route('partners.index')->with('success', 'partner updated successfully.');
        } catch (\Throwable $th) {
            \Log::error('Partner update failed: ' . $th->getMessage());

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status' => 'error',
                    'msg'    => 'Update failed. Please try again later.'
                ], 500);
            }

            return redirect()->back()->with('error', 'Update failed. Please try again later.');
        }
    }

    public function destroy(Request $request, Partner $partner)
    {
        // delete logo
        if (! empty($partner->logo) && file_exists(public_path($partner->logo))) {
            @unlink(public_path($partner->logo));
        }

        $partner->delete();

        if ($request->ajax()) {
            return response()->json([
                'status'  => 'success',
                'msg'     => 'Partner deleted successfully.',
                'data_id' => $partner->id,
            ]);
        }

        return redirect()->route('partners.index')->with('success', 'Partner deleted.');
    }

}
