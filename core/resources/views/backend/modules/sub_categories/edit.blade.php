@extends('backend.layouts.master')

@section('meta')
    <title>Edit Subcategory</title>
@endsection

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <div>
            <h6 class="fw-semibold mb-0">Edit Subcategory</h6>
            <p class="text-muted m-0">Update Subcategory details</p>
        </div>
        <div>
            <a href="{{ route('sub.category.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="ri-arrow-left-line"></i> Back to list
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header py-16 px-24 border-0">
            <h5 class="card-title mb-0">SubCategory Edit Form</h5>
        </div>

        <div class="card-body p-24">
            <form id="subCategoryEditForm" action="{{ route('sub.category.update', $subcategory) }}" method="post"
                enctype="multipart/form-data" novalidate>
                @csrf
                @method('PUT')

                <div class="row">
                    {{-- Title --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title"
                            class="form-control radius-8 @error('title') is-invalid @enderror"
                            value="{{ old('title', $subcategory->title) }}">
                        <div class="invalid-feedback d-block name-error"
                            style="{{ $errors->has('title') ? '' : 'display:none' }}">
                            {{ $errors->first('title') }}
                        </div>
                    </div>

                    {{-- Parent Category selector (optional, if applicable) --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Category Name</label>
                        <select name="category_id" class="form-control">
                            <option value="">-- Select category --</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}"
                                    {{ old('category_id', $subcategory->category_id) == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- slug --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Slug</label>
                        <input type="text" name="slug"
                            class="form-control radius-8 @error('slug') is-invalid @enderror"
                            value="{{ old('slug', $subcategory->slug) }}">
                        <div class="invalid-feedback d-block slug-error"
                            style="{{ $errors->has('slug') ? '' : 'display:none' }}">
                            {{ $errors->first('slug') }}
                        </div>
                    </div>

                    {{-- description --}}
                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" id="description" rows="6"
                            class="form-control @error('description') is-invalid @enderror" placeholder="Full description...">{{ old('description', $subcategory->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- is_active --}}
                    <div class="col-12 mb-8">
                        <div class="form-switch switch-purple d-flex align-items-center gap-3">
                            <input type="hidden" name="is_active" value="0">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1"
                                id="subCategoryIsActive" {{ old('is_active', $subcategory->is_active) == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="subCategoryIsActive">Enable this subcategory</label>
                        </div>
                    </div>
                </div>

                <div class="col-12 d-flex gap-2 mt-3">
                    <a href="{{ route('sub.category.index') }}"
                        class="btn border border-danger-600 text-danger-600 px-40 py-11 radius-8">Cancel</a>
                    <button type="submit" class="btn btn-primary px-48 py-12 radius-8">Update</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('script')
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

    <script>
        (function() {

            // CKEditor init for multiple fields
            const editorFields = ['description'];
            const editors = {};

            const initEditor = (id) => {
                const textarea = document.getElementById(id);
                if (!textarea) return Promise.resolve();

                return ClassicEditor
                    .create(textarea, {
                        toolbar: {
                            items: [
                                'heading', '|',
                                'bold', 'italic', 'underline', 'link', 'bulletedList', 'numberedList',
                                '|',
                                'outdent', 'indent', '|',
                                'blockQuote', 'insertTable', 'mediaEmbed', 'undo', 'redo',
                                'removeFormat'
                            ]
                        },
                        table: {
                            contentToolbar: ['tableColumn', 'tableRow', 'mergeTableCells']
                        },
                    })
                    .then(editor => {
                        editors[id] = editor;
                    })
                    .catch(error => {
                        console.error('CKEditor init error for #' + id, error);
                    });
            };

            // initialize all editors (wait for promises)
            Promise.all(editorFields.map(id => initEditor(id))).then(() => {
                // editors ready
            });

            // On submit: update source elements and prevent double submit
            const form = document.getElementById('subCategoryEditForm');
            const submitBtn = document.getElementById('submitBtn');
            if (form && submitBtn) {
                form.addEventListener('submit', function(e) {
                    // update underlying textareas with editor data
                    Object.values(editors).forEach(ed => {
                        try {
                            ed.updateSourceElement();
                        } catch (err) {
                            /* ignore */ }
                    });

                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Updating...';
                });
            }
        })();
    </script>

    <script>
        (function() {
            function slugify(text) {
                return text
                    .toString()
                    .normalize('NFKD')
                    .replace(/[\u0300-\u036F]/g, '')
                    .toLowerCase()
                    .trim()
                    .replace(/[^a-z0-9\s-]/g, '')
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-');
            }

            const titleInput = document.querySelector('[name="title"]');
            const slugInput = document.querySelector('[name="slug"]');

            if (!titleInput || !slugInput) return;

            // 🔑 IMPORTANT:
            // assume slug is auto unless user types in slug field
            slugInput.dataset.auto = "true";

            titleInput.addEventListener('input', function() {
                if (slugInput.dataset.auto !== "true") return;

                const title = this.value.trim();
                if (!title) return;

                slugInput.value = slugify(title);
            });

            slugInput.addEventListener('input', function() {
                // user touched slug → stop auto updates
                slugInput.dataset.auto = "false";
            });
        })();
    </script>
@endsection

