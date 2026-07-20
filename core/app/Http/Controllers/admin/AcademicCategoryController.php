<?php
namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AcademicCategoryController extends Controller
{
    public function index()
    {
        return view('backend.modules.academics.categories.index');
    }

    public function listAjax(Request $request)
    {
        $columns   = ['id', 'title', 'slug', 'image', 'icon', 'short_description', 'description', 'status'];
        $draw      = (int) $request->input('draw');
        $start     = (int) $request->input('start', 0);
        $length    = (int) $request->input('length', 10);
        $orderIdx  = (int) $request->input('order.0.column', 0);
        $orderDir  = strtolower($request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $searchVal = trim($request->input('search.value', ''));

        $base = AcademicCategory::query()
            ->select(['id', 'title', 'slug', 'image', 'icon', 'short_description', 'description', 'status']);

        $total = (clone $base)->count();

        // search
        if ($searchVal !== '') {
            $base->where(function ($q) use ($searchVal) {
                $q->where('title', 'like', "%{$searchVal}%")
                    ->orWhere('slug', 'like', "%{$searchVal}%")
                    ->orWhere('description', 'like', "%{$searchVal}%")
                    ->orWhere('short_description', 'like', "%{$searchVal}%");
            });
        }

        $filtered = (clone $base)->count();

        $orderCol = $columns[$orderIdx] ?? 'id';

        $rows = $base->orderBy($orderCol, $orderDir)
            ->skip($start)->take($length)->get();

        $data = [];
        foreach ($rows as $category) {
            $titleCol = '<strong>' . e($category->title) . '</strong><br>';

            $slug     = e($category->slug ?? '—');
            
            $imageCol = '—';
            if (! empty($category->image)) {
                $imageUrl = function_exists('image') ? image($category->image) : asset($category->image);
                $imageCol = '<img src="' . e($imageUrl) . '" alt="' . e($category->title) . '" class="w-50-px h-50-px object-fit-cover">';
            }

            $iconCol = '—';
            if (! empty($category->icon)) {
                $iconUrl = function_exists('image') ? image($category->icon) : asset($category->icon);
                $iconCol = '<img src="' . e($iconUrl) . '" alt="' . e($category->title) . '" class="w-50-px h-50-px object-fit-contain">';
            }

            $description = $category->description
                ? \Illuminate\Support\Str::limit(e(strip_tags($category->description)), 50)
                : '—';

            $shortDesc = $category->short_description
                ? \Illuminate\Support\Str::limit(e(strip_tags($category->short_description)), 50)
                : '—';

            $status = $category->status
                ? '<span class="badge text-sm fw-semibold bg-dark-success-gradient px-20 py-9 radius-4 text-white">Active</span>'
                : '<span class="badge text-sm fw-semibold bg-dark-warning-gradient px-20 py-9 radius-4 text-white">Inactive</span>';

            $editUrl   = route('category.edit', $category);
            $deleteUrl = route('category.destroy', $category);

            $actions = '<div class="d-inline-flex justify-content-end gap-1 w-100">
                    <a href="' . $editUrl . '"
                        class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
                        bg-success-focus text-success-main"
                        title="Edit">
                        <iconify-icon icon="lucide:edit"></iconify-icon>
                    </a>

                    <a href="#"
                        class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
                        bg-danger-focus text-danger-main btn-category-delete"
                        data-id="' . $category->slug . '"
                        data-url="' . $deleteUrl . '"
                        title="Delete">
                        <iconify-icon icon="mdi:delete"></iconify-icon>
                    </a>
                </div>';

            $data[] = [
                $category->id,
                $titleCol,
                $slug,
                $imageCol,
                $iconCol,
                $shortDesc,
                $description,
                $status,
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

        return view('backend.modules.academics.categories.create');
    }

    public function store(Request $request)
    {
        // 1. Validate Request
        $validated = $request->validate([
            'title'             => 'required|string|max:191',
            'slug'              => 'nullable|string|max:191',
            'image'             => 'nullable|image|mimes:jpg,png,jpeg',
            'icon'              => 'nullable|image|mimes:jpg,png,jpeg,svg,gif,webp|max:2048',
            'description'       => 'nullable|string',
            'short_description' => 'nullable|string',
            'status'            => 'nullable|boolean',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = uploadImage($request->file('image'), 'academic-category/images');
        }

        $iconPath = null;
        if ($request->hasFile('icon')) {
            $iconPath = uploadImage($request->file('icon'), 'academic-category/icons');
        }

        // 2. Create slug
        $slug = ! empty($validated['slug'])
            ? Str::slug($validated['slug'])
            : Str::slug($validated['title']);

        // 3. Ensure slug is unique
        $baseSlug = $slug;
        $i        = 1;
        while (AcademicCategory::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $i++;
        }

        // 4. Save category
        $category              = new AcademicCategory();
        $category->title       = $validated['title'];
        $category->slug        = $slug;
        $category->image       = $imagePath ?? null;
        $category->icon        = $iconPath ?? null;
        $category->description = $validated['description'] ?? null;
        $category->short_description = $validated['short_description'] ?? null;
        $category->status      = $validated['status'] ?? 0;

        $category->save();

        // 5. Return response
        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'msg'    => 'Category created successfully.',
                'data'   => $category,
                'slug'   => $slug,
            ], 201);
        }

        return redirect()
            ->route('category.index')
            ->with('success', 'Category created successfully.');
    }

    public function edit(AcademicCategory $category)
    {
        //$category = AcademicCategory::findOrFail($id);
        return view('backend.modules.academics.categories.edit', compact('category'));
    }

    public function update(Request $request, AcademicCategory $category)
    {
        // 1. Validate request
        $validated = $request->validate([
            'title'             => 'required|string|max:191',
            'slug'              => 'nullable|string|max:191',
            'image'             => 'nullable|image|mimes:jpg,png,jpeg',
            'icon'              => 'nullable|image|mimes:jpg,png,jpeg,svg,gif,webp|max:2048',
            'description'       => 'nullable',
            'short_description' => 'nullable',
            'status'            => 'nullable',
        ]);

        // Build slug
        $slugSource = ! empty($validated['slug']) ? $validated['slug'] : ($validated['title'] ?? $category->title);
        $slug       = Str::slug($slugSource);

        $baseSlug = $slug;
        $i        = 1;
        while (AcademicCategory::where('slug', $slug)->where('id', '!=', $category->id)->exists()) {
            $slug = $baseSlug . '-' . $i++;
        }

        if ($request->hasFile('image')) {
            if ($category->image) {
                Storage::delete($category->image);
            }
            $category->image = uploadImage($request->file('image'), 'academic-category/images');
        }

        if ($request->hasFile('icon')) {
            if ($category->icon) {
                Storage::delete($category->icon);
            }
            $category->icon = uploadImage($request->file('icon'), 'academic-category/icons');
        }

        $category->title       = $validated['title'] ?? $category->title;
        $category->slug        = $slug;
        $category->description = $validated['description'] ?? $category->description;
        $category->short_description = $validated['short_description'] ?? $category->short_description;
        $category->status      = $request->boolean('status');

        $category->save();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'msg'    => 'Category updated successfully.',
                'data'   => $category,
                'slug'   => $slug,
            ], 200);
        }

        return redirect()->route('category.index')->with('success', 'Category updated.');
    }

    public function destroy(AcademicCategory $category)
    {
        // Check if any academics are attached to this category
        $academicCount = $category->academics()->count();

        if ($academicCount > 0) {
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'status' => 'error',
                    'msg'    => "Cannot delete: {$academicCount} academic item(s) are attached to this category. Remove them first.",
                ], 409);
            }
            return back()->with('error', "Cannot delete: {$academicCount} academic item(s) are attached to this category.");
        }

        $category->delete();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['status' => 'success', 'msg' => 'Deleted.'], 200);
        }

        return redirect()->route('category.index')->with('success', 'Category deleted.');
    }
}
