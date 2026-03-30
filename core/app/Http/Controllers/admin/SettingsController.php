<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::all();
        $settingOrder = [];

        foreach ($settings as $order) {
            $settingOrder[$order->key] = $order->value;
        }
        extract($settingOrder);
        return view('backend.modules.settings.index', compact(array_keys($settingOrder)));
    }

    public function listAjax(Request $request)
    {
        $columns   = ['id', 'key', 'value', 'created_at'];
        $draw      = (int) $request->input('draw', 0);
        $start     = (int) $request->input('start', 0);
        $length    = (int) $request->input('length', 10);
        $orderIdx  = (int) $request->input('order.0.column', 0);
        $orderDir  = strtolower($request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $searchVal = trim((string) $request->input('search.value', ''));

        $base = Setting::query()->select(['id', 'key', 'value', 'created_at']);
        $total = (clone $base)->count();

        if ($searchVal !== '') {
            $base->where(function ($q) use ($searchVal) {
                $q->where('key', 'like', "%{$searchVal}%");
            });
        }

        $filtered = (clone $base)->count();

        $orderCol = $columns[$orderIdx] ?? 'id';

        $rows = $base->orderBy($orderCol, $orderDir)
            ->skip($start)->take($length)->get();

        $data = [];
        foreach ($rows as $setting) {

            $nameCol = '<strong>' . e($setting->key) . '</strong>';


            $actions = '<div class="d-inline-flex justify-content-end gap-1 w-100">
            <a href="#"
               class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
               bg-success-focus text-success-main AjaxModal"
               data-ajax-modal="' . route('settings.editModal', $setting->id) . '"
               data-size="lg"
               data-onsuccess="settingsIndex.onSaved"
               title="Edit">
               <iconify-icon icon="lucide:edit"></iconify-icon>
            </a>

            <a href="#"
               class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
               bg-danger-focus text-danger-main btn-settings-delete"
               data-id="' . $setting->id . '"
               data-url="' . route('settings.destroy', $setting->id) . '"
               title="Delete">
               <iconify-icon icon="mdi:delete"></iconify-icon>
            </a>
        </div>';
            $file_link = '<a href="' . filePath($setting->file_path) . '" class="text-primary">setting File</a>';

            $data[] = [
                $setting->id,
                $nameCol,
                $setting->value,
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
        $settings = Setting::all();
        $settingOrder = [];

        foreach ($settings as $order) {
            $settingOrder[$order->key] = $order->value;
        }
        extract($settingOrder);

        return view('backend.modules.settings.create', compact(array_keys($settingOrder)));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name'        => 'nullable|string|max:255',
            'title'        => 'nullable|string|max:255',
            'email'        => 'nullable|email|max:255',
            'phone'        => 'nullable|string|max:255',
            'website'        => 'nullable|string|max:255',
            'address'        => 'nullable|string|max:255',
            'country'        => 'nullable|string|max:255',
            'state'        => 'nullable|string|max:255',
            'city'        => 'nullable|string|max:255',
            'logo'        => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'icon'        => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'meta_image'        => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'facebook'        => 'nullable|string|max:255',
            'instagram'        => 'nullable|string|max:255',
            'twitter'        => 'nullable|string|max:255',
            'linkedin'        => 'nullable|string|max:255',
            'description'        => 'nullable|string|max:255',
            'undergraduate_seat'        => 'nullable|integer',
            'active_research_lab'        => 'nullable|integer',
            'major_material'        => 'nullable|string|max:255',



        ]);


        foreach ($validated as $key => $value) {

            // Handle file upload
            $savedValue = $request->hasFile($key)
                ? uploadImage($request->file($key), 'settings/images')
                : $value;

            // Update existing row
            Setting::where('key', $key)->update([
                'value' => $savedValue
            ]);
        }



        return response()->json([
            'status' => 'success',
            'msg'    => 'setting created successfully.',

        ], 201);
    }

    public function editModal(Request $request, Setting $settings)
    {


        return view('backend.modules.settings.edit_modal', compact('settings'));
    }



    public function update(Request $request, setting $settings)
    {

        $validated = $request->validate([
            'key'        => 'required|string|max:191',
            'value'  => 'required|string|max:191',


        ]);

        $data = [
            'key'        => ($validated['key']),
            'value' => $validated['value'],
        ];

        $settings->update($data);

        return response()->json([
            'status' => 'success',
            'msg'    => 'setting updated successfully.',
            'data'   => $settings,
        ], 200);
    }

    public function destroy(Request $request, setting $settings)
    {



        $settings->delete();

        if ($request->ajax()) {
            return response()->json([
                'status'  => 'success',
                'msg'     => 'setting deleted successfully.',
                'data_id' => $settings->id,
            ]);
        }

        return redirect()->route('settings.index')->with('success', 'setting deleted.');
    }

    public function select2(Request $r)
    {

        $q = trim($r->input('q', ''));
        $type = $r->type;
        $base = setting::query();


        if ($q !== '') {
            $base->where(function ($x) use ($q) {
                $x->where('name', 'like', "%{$q}%");
            });
        }

        $items = $base->orderBy('id', 'desc')
            ->limit(20)->get(['id', 'title']);


        return response()->json([
            'results' => $items->map(fn($t) => [
                'id'   => $t->id,
                'text' => $t->title
            ])
        ]);
    }
}
