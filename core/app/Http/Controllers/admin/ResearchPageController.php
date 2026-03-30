<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;
use App\Models\ResearchPage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ResearchPageController extends Controller
{

      public function index()
    {
        return view('backend.modules.research_project.page_builder.index');
    }

    public function listAjax(Request $request)
    {
        $columns   = ['id','menu_title','slug','page_title','description','status'];
        $draw      = (int) $request->input('draw');
        $start     = (int) $request->input('start', 0);
        $length    = (int) $request->input('length', 10);
        $orderIdx  = (int) $request->input('order.0.column', 0);
        $orderDir  = strtolower($request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $searchVal = trim($request->input('search.value', ''));

        $base = ResearchPage::query()
            ->select(['id','menu_title','slug','page_title','description','status']);

        $total = (clone $base)->count();

        if ($searchVal !== '') {
            $base->where(function ($q) use ($searchVal) {
                $q->where('menu_title', 'like', "%{$searchVal}%")
                    ->orWhere('page_title', 'like', "%{$searchVal}%")
                    ->orWhere('status','like', "%{$searchVal}%")
                    ->orWhere('description', 'like', "%{$searchVal}%");
            });
        }

        $filtered = (clone $base)->count();

        $orderCol = $columns[$orderIdx] ?? 'id';

        $rows = $base->orderBy($orderCol, $orderDir)
            ->skip($start)->take($length)->get();

        $data = [];
        foreach ($rows as $research_page) {
            // Title column (title + small meta)
            $titleCol = '<strong>' . e($research_page->menu_title) . '</strong>';
             $pageTitle = '<strong>' . e($research_page->page_title) . '</strong>';
            $slug  = e($research_page->slug ?? '—');

$status = $research_page->status
                ? '<span class="badge text-sm fw-semibold bg-dark-success-gradient px-20 py-9 radius-4 text-white">Active</span>'
                : '<span class="badge text-sm fw-semibold bg-dark-warning-gradient px-20 py-9 radius-4 text-white">Inactive</span>';
            $description  = Str::limit(strip_tags($research_page->description ?? ''), 50, '...');


            // Routes
            $editUrl   = route('research.page.edit', $research_page->id);
            $deleteUrl = route('research.page.destroy', $research_page->id);

            $actions = '<div class="d-inline-flex justify-content-end gap-1 w-100">
            <a href="' . $editUrl . '"
               class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
               bg-success-focus text-success-main"
               title="Edit">
               <iconify-icon icon="lucide:edit"></iconify-icon>
            </a>

            <a href="#"
               class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
               bg-danger-focus text-danger-main btn-research-delete"
               data-id="' . $research_page->id . '"
               data-url="' . $deleteUrl . '"
               title="Delete">
               <iconify-icon icon="mdi:delete"></iconify-icon>
            </a>
        </div>';

            $data[] = [
                $research_page->id,
                $titleCol,
                $pageTitle,
                $slug,
                $status,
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

        return view('backend.modules.research_project.page_builder.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'menu_title'                 => 'required',
            'slug'                  => 'nullable|unique:research_pages,slug',
            'page_title'         => 'nullable',
             'status'   => 'nullable|boolean',
            'description'           => 'nullable',


        ]);

        // Create research first
        $research_page = new ResearchPage();
        $research_page->menu_title        = $request->menu_title;
        $research_page->slug         = $request->slug ?: Str::slug($request->menu_title);
        $research_page->page_title        = $request->page_title;
         $research_page->status      = $validated['status'] ?? 0;
        $research_page->description = $request->description;

        $research_page->save();



        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Research Page created successfully.',
                'data'    => $research_page,
            ]);
        }
        return redirect()->route('research.page.index')->with('success', 'Research Page created successfully.');
    }

    public function edit($id)
    {
        $research_page = ResearchPage::findOrFail($id);
        return view('backend.modules.research_project.page_builder.edit', compact('research_page'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([

            'menu_title'         => 'nullable',
            'page_title'                 => 'nullable',
            'slug'                  => 'nullable',
            'status'               =>  'nullable',
            'description'           => 'nullable',

        ]);

        $research_page = ResearchPage::findOrFail($id);

        DB::beginTransaction();

        try {
            // Update basic fields
            $research_page->update([
                'menu_title' => $request->input('menu_title'),
                'page_title' => $request->input('page_title'),
                'slug' => $request->input('slug'),
                'status'=> $request->boolean('status'),
                'description' => $request->input('description'),
            ]);

            DB::commit();

            return redirect()
                ->route('research.page.index')
                ->with('success', 'Research Page updated successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('ResearchPage update failed: ' . $e->getMessage(), ['exception' => $e]);

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong while updating the research Page.'
            ], 500);
        }
    }


    public function destroy(Request $request, ResearchPage $research_page)
    {
        $research_page->delete();

        if ($request->ajax()) {
            return response()->json([
                'status'  => 'success',
                'msg'     => 'Research Page deleted successfully.',
                'data_id' => $research_page->id,
            ], 200);
        }

        return redirect()->route('research.page.index')->with('success', 'Research Page deleted.');
    }
}
