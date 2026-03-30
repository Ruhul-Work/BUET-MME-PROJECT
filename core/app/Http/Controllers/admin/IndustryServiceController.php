<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\IndustryService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;


class IndustryServiceController extends Controller
{
    public function index()
    {
        return view('backend.modules.industry_services.index');
    }

    public function listAjax(Request $request)
    {
        $columns   = ['id', 'title', 'slug', 'introduction', 'consultancy', 'contact', 'description'];
        $draw      = (int) $request->input('draw');
        $start     = (int) $request->input('start', 0);
        $length    = (int) $request->input('length', 10);
        $orderIdx  = (int) $request->input('order.0.column', 0);
        $orderDir  = strtolower($request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $searchVal = trim($request->input('search.value', ''));

        $base = IndustryService::query()
            ->select(['id', 'title', 'slug',  'introduction', 'consultancy', 'contact', 'description']);

        $total = (clone $base)->count();

        if ($searchVal !== '') {
            $base->where(function ($q) use ($searchVal) {
                $q->where('title', 'like', "%{$searchVal}%")
                    ->orWhere('slug', 'like', "%{$searchVal}%")
                    ->orWhere('introduction', 'like', "%{$searchVal}%")
                    ->orWhere('consultancy', 'like', "%{$searchVal}%")
                    ->orWhere('contact', 'like', "%{$searchVal}%")
                    ->orWhere('description', 'like', "%{$searchVal}%");
            });
        }

        $filtered = (clone $base)->count();

        $orderCol = $columns[$orderIdx] ?? 'id';

        $rows = $base->orderBy($orderCol, $orderDir)
            ->skip($start)->take($length)->get();

        $data = [];
        foreach ($rows as $industryservice) {
            // Title column (title + small meta)
            $titleCol = '<strong>' . e($industryservice->title) . '</strong>';
            $slug  = e($industryservice->slug ?? '—');

            // Short versions of long fields
            $introduction = Str::limit(strip_tags($industryservice->introduction ?? ''), 30, '...');
            $consultancy  = Str::limit(strip_tags($industryservice->consultancy ?? ''), 30, '...');
            $contact  = Str::limit(strip_tags($industryservice->contact ?? ''), 30, '...');
            $description  = Str::limit(strip_tags($industryservice->description ?? ''), 50, '...');

            // Routes
            $editUrl   = route('industryService.edit', $industryservice->id);
            $deleteUrl = route('industryService.destroy', $industryservice->id);

            $actions = '<div class="d-inline-flex justify-content-end gap-1 w-100">
            <a href="' . $editUrl . '"
               class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
               bg-success-focus text-success-main"
               title="Edit">
               <iconify-icon icon="lucide:edit"></iconify-icon>
            </a>

            <a href="#"
               class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
               bg-danger-focus text-danger-main btn-industryService-delete"
               data-id="' . $industryservice->id . '"
               data-url="' . $deleteUrl . '"
               title="Delete">
               <iconify-icon icon="mdi:delete"></iconify-icon>
            </a>
        </div>';

            $data[] = [
                $industryservice->id,
                $titleCol,
                $slug,
                $introduction,
                $consultancy,
                $contact,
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
        $industryservice = IndustryService::orderBy('title')->get();

        return view('backend.modules.industry_services.create', compact('industryservice'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'            => 'nullable',
            'slug'             => 'nullable',
            'introduction'     => 'nullable',
            'consultancy'      => 'nullable',
            'contact'          => 'nullable',
            'description'      => 'nullable',

        ]);

        // Create industry & service first
        $industryservice = new IndustryService();
        $industryservice->title        = $request->title;
        $industryservice->slug        = $request->slug;
        $industryservice->introduction    = $request->introduction;
        $industryservice->consultancy    = $request->consultancy;
        $industryservice->contact    = $request->contact;
        $industryservice->description = $request->description;

        $industryservice->save();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Industry & Service created successfully.',
                'data'    => $industryservice,
            ]);
        }
        return redirect()->route('industryService.index')->with('success', 'Industry & Service created successfully.');
    }

    public function edit($id)
    {
        $industryservice = IndustryService::findOrFail($id);
        return view('backend.modules.industry_services.edit', compact('industryservice'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([

            'title'            => 'nullable',
            'slug'             => 'nullable',
            'introduction'     => 'nullable',
            'consultancy'      => 'nullable',
            'contact'          => 'nullable',
            'description'      => 'nullable',
        ]);

        $industryservice = IndustryService::findOrFail($id);

        DB::beginTransaction();

        try {
            // Update basic fields
            $industryservice->update([

                'title' => $request->input('title'),
                'slug' => $request->input('slug'),
                'introduction' => $request->input('introduction'),
                'consultancy' => $request->input('consultancy'),
                'contact' => $request->input('contact'),
                'description' => $request->input('description'),
            ]);



            return redirect()
                ->route('industryService.index')
                ->with('success', 'Industry & Service updated successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Industry & Service update failed: ' . $e->getMessage(), ['exception' => $e]);

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong while updating the Industry & Service.'
            ], 500);
        }
    }

    // public function destroy(Request $request, IndustryService $industryservice)
    // {
    //     // dd($request->all());
    //     $industryservice->delete();

    //     if ($request->ajax()) {
    //         return response()->json([
    //             'status'  => 'success',
    //             'msg'     => 'Industry & Service deleted successfully.',
    //             'data_id' => $industryservice->id,
    //         ], 200);
    //     }

    //     return redirect()->route('industryService.index')->with('success', 'Industry & Service deleted.');
    // }
    public function destroy(Request $request, IndustryService $service)
    {
        $service->delete();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['status' => 'success', 'msg' => 'Deleted.'], 200);
        }

        return redirect()->route('industryService.index')->with('success', 'Industry & Service deleted.');
    }
}
