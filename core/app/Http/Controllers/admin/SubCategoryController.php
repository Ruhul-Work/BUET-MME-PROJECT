<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;


class SubCategoryController extends Controller
{
    public function index()
    {
        return view('backend.modules.sub_categories.index');
    }

    public function listAjax(Request $request)
    {
        $columns   = ['id', 'category_id', 'title', 'slug', 'description', 'is_active'];
        $draw      = (int) $request->input('draw');
        $start     = (int) $request->input('start', 0);
        $length    = (int) $request->input('length', 10);
        $orderIdx  = (int) $request->input('order.0.column', 0);
        $orderDir  = strtolower($request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $searchVal = trim($request->input('search.value', ''));

        // base query
        $base = SubCategory::query()
            ->select(['id', 'category_id', 'title', 'slug', 'description', 'is_active']);

        $total = (clone $base)->count();

        // search
        if ($searchVal !== '') {
            $base->where(function ($q) use ($searchVal) {
                $q->where('category_id', 'like', "%{$searchVal}%")
                    ->orWhere('title', 'like', "%{$searchVal}%")
                    ->orWhere('slug', 'like', "%{$searchVal}%")
                    ->orWhere('is_active', 'like', "%{$searchVal}%")
                    ->orWhere('description', 'like', "%{$searchVal}%");
            });
        }

        $filtered = (clone $base)->count();

        $orderCol = $columns[$orderIdx] ?? 'id';

        $rows = $base->orderBy($orderCol, $orderDir)
            ->skip($start)->take($length)->get();

        $data = [];
        foreach ($rows as $subcategory) {

            //$catId  = e($subcategory->category_id ?? '—');
            $catId = '<strong>' . e($subcategory->category_id ?? '—') . '</strong><br>'
                . '<small class="text-muted">Title: ' . e($subcategory->category->title ?? '—') . '</small><br>';


            $titleCol = '<strong>' . e($subcategory->title) . '</strong><br>';

            $slug  = e($subcategory->slug ?? '—');
              //$description = e($subcategory->description ?? '—');
            $description = Str::limit(strip_tags($subcategory->description ?? ''), 50, '...');

            $active = $subcategory->is_active
                ? '<span class="badge text-sm fw-semibold bg-dark-success-gradient px-20 py-9 radius-4 text-white">Active</span>'
                : '<span class="badge text-sm fw-semibold bg-dark-warning-gradient px-20 py-9 radius-4 text-white">Inactive</span>';


            $editUrl   = route('sub.category.edit', $subcategory);
            $deleteUrl = route('sub.category.destroy', $subcategory);

            $actions = '<div class="d-inline-flex justify-content-end gap-1 w-100">
                    <a href="' . $editUrl . '"
                        class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
                        bg-success-focus text-success-main"
                        title="Edit">
                        <iconify-icon icon="lucide:edit"></iconify-icon>
                    </a>

                    <a href="#"
                        class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
                        bg-danger-focus text-danger-main btn-subcategory-delete"
                        data-id="' . $subcategory->slug . '"
                        data-url="' . $deleteUrl . '"
                        title="Delete">
                        <iconify-icon icon="mdi:delete"></iconify-icon>
                    </a>
                </div>';

            $data[] = [
                $subcategory->id,
                $catId,
                $titleCol,
                $slug,
                $description,
                $active,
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

    public function create(Request $request)
    {
        $categories = Category::orderBy('title')->get();

        return view('backend.modules.sub_categories.create', compact('categories'));
    }

    public function store(Request $request)
    {
        // 1. Validate Request
        $validated = $request->validate([
            'category_id' => 'nullable|string|max:191',
            'title'       => 'nullable|string|max:191',
            'slug'        => 'nullable|string|max:191',
            'is_active'   => 'nullable|boolean',
            'description' => 'nullable|string|max:50',
        ]);

        // 2. Create slug 
        $slug = !empty($validated['slug'])
            ? Str::slug($validated['slug'])
            : Str::slug($validated['title']);

        // 3. Ensure slug is unique
        $baseSlug = $slug;
        $i = 1;
        while (SubCategory::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $i++;
        }

        // 4. Save Subcategory
        $subcategory = new SubCategory();
        $subcategory->category_id       = $validated['category_id'];
        $subcategory->title       = $validated['title'];
        $subcategory->slug        = $slug;
        $subcategory->is_active       = $validated['is_active'] ?? 0;
        $subcategory->description = $validated['description'] ?? null;
        $subcategory->save();

        // 5. Return response
        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'msg'    => 'subcategory created successfully.',
                'data'   => $subcategory,
                'slug'   => $slug,
            ], 201);
        }

        return redirect()
            ->route('sub.category.index')
            ->with('success', 'Subcategory created successfully.');
    }

    public function edit(SubCategory $subcategory)
    {
        $categories = Category::orderBy('title')->get();

        return view('backend.modules.sub_categories.edit', compact('categories', 'subcategory'));
    }

    public function update(Request $request, SubCategory $subcategory)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:191',
            'slug' => 'nullable|string|max:191',
            'description' => 'nullable|string',
            'category_id' => 'nullable|exists:academic_category,id',
            'is_active' => 'nullable',
        ]);

        $slugSource = $validated['slug'] ?? $validated['title'] ?? $subcategory->title;
        $slug = Str::slug($slugSource);
        $baseSlug = $slug;
        $i = 1;
        while (SubCategory::where('slug', $slug)->where('id', '!=', $subcategory->id)->exists()) {
            $slug = $baseSlug . '-' . $i++;
        }

        $subcategory->title = $validated['title'];
        $subcategory->slug = $slug;
        $subcategory->description = $validated['description'] ?? null;
        $subcategory->category_id = $validated['category_id'] ?? null;
        $subcategory->is_active = $request->boolean('is_active');

        $subcategory->save();

        // respond or redirect...
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'msg'    => 'Subcategory updated successfully.',
                'data'   => $subcategory,
                'slug'   => $slug,
            ], 200);
        }

        return redirect()->route('sub.category.index')->with('success', 'Subcategory updated.');
    }

    public function destroy(SubCategory $subcategory)
    {
        $subcategory->delete();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['status' => 'success', 'msg' => 'Deleted.'], 200);
        }

        return redirect()->route('sub.category.index')->with('success', 'Subcategory deleted.');
    }
}
