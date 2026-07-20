@extends('backend.layouts.master')

@section('meta')
    <title>Create Subcategory</title>
@endsection

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <div>
            <h6 class="fw-semibold mb-0">Add Subcategory</h6>
            <p class="text-muted m-0">Create a new Subcategory entry</p>
        </div>
        <div>
            <a href="{{ route('sub.category.index') }}" class="btn btn-sm btn-outline-primary">
                <i class="ri-arrow-left-line"></i> Back to list
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header py-16 px-24 border-0">
            <h5 class="card-title mb-0">Subcategory Form</h5>
        </div>

        <div class="card-body p-24">
            <form id="subcategoryCreateForm" action="{{ route('sub.category.store') }}" method="post"
                enctype="multipart/form-data">
                @csrf

                <div class="row">
                    {{-- category Id --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Category <span class="text-danger">*</span></label>

                        <select name="category_id" class="form-control radius-8 @error('category_id') is-invalid @enderror">

                            <option value="">Select Category</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->title }}
                                </option>
                            @endforeach
                        </select>

                        <div class="invalid-feedback d-block category_id-error"
                            style="{{ $errors->has('category_id') ? '' : 'display:none' }}">
                            {{ $errors->first('category_id') }}
                        </div>
                    </div>

                    {{-- title --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title"
                            class="form-control radius-8 @error('title') is-invalid @enderror" placeholder="e.g. something else"
                            value="{{ old('title') }}">
                        <div class="invalid-feedback d-block title-error"
                            style="{{ $errors->has('title') ? '' : 'display:none' }}">
                            {{ $errors->first('title') }}
                        </div>
                    </div>

                    {{-- slug --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Slug <span class="text-danger">*</span></label>
                        <input type="text" name="slug"
                            class="form-control radius-8 @error('slug') is-invalid @enderror"
                            value="{{ old('slug') }}">
                        <div class="invalid-feedback d-block slug-error"
                            style="{{ $errors->has('slug') ? '' : 'display:none' }}">
                            {{ $errors->first('slug') }}
                        </div>
                    </div>

                    {{-- is_active --}}
                    <div class="col-12 mb-8">
                        <label class="form-label text-sm mb-8">Active?</label>

                        <div class="form-switch switch-purple d-flex align-items-center gap-3">
                            <input type="hidden" name="is_active" value="0">

                            <input class="form-check-input" type="checkbox" name="is_active" value="1"
                                id="subcategoryIsActive" {{ old('is_active', 1) == 1 ? 'checked' : '' }}>

                            <label class="form-check-label" for="subcategoryIsActive">
                                Enable this subcategory
                            </label>
                        </div>

                        <div class="invalid-feedback d-block is_active-error"
                            style="{{ $errors->has('is_active') ? '' : 'display:none' }}">
                            {{ $errors->first('is_active') }}
                        </div>
                    </div>

                    {{-- description --}}
                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" id="description" rows="6"
                            class="form-control @error('description') is-invalid @enderror" placeholder="Full description...">{!! clean(old('description')) !!}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-12 d-flex gap-2 mt-3">
                    <a href="{{ route('sub.category.index') }}"
                        class="btn border border-danger-600 text-danger-600 px-40 py-11 radius-8">Cancel</a>
                    <button type="submit" class="btn btn-primary px-48 py-12 radius-8" id="submitBtn">Save</button>
                </div>

            </form>
        </div>
    </div>
@endsection

@section('script')
   <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <script>
        (function() {
            function slugify(text) {
                return text
                    .toString()
                    .normalize('NFKD') // remove accents
                    .replace(/[\u0300-\u036F]/g, '') // combining marks
                    .toLowerCase()
                    .trim()
                    .replace(/[^a-z0-9\s-]/g, '') // remove invalid chars
                    .replace(/\s+/g, '-') // spaces → hyphens
                    .replace(/-+/g, '-'); // collapse ---
            }

            const titleInput = document.querySelector('[name="title"]');
            const slugInput = document.querySelector('[name="slug"]');

            if (!titleInput || !slugInput) return;

            let lastAutoSlug = slugInput.value.trim();

            titleInput.addEventListener('input', function() {
                const title = this.value.trim();
                if (!title) return;

                const autoSlug = slugify(title);

                // Only replace slug if user didn’t manually modify it
                if (!slugInput.dataset.manualEdit &&
                    (!slugInput.value || slugInput.value === lastAutoSlug)) {

                    slugInput.value = autoSlug;
                    lastAutoSlug = autoSlug;
                }
            });

            slugInput.addEventListener('input', function() {
                this.dataset.manualEdit = "true"; // user manually edited
            });

            // CKEditor init for multiple fields
            const editorFields = ['description'];
            const editors = {};

            editorFields.forEach(id => {
                const textarea = document.getElementById(id);
                if (!textarea) return;

                ClassicEditor
                    .create(textarea, {
                        // toolbar & options can be customized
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
                        // remove some plugins to keep bundle small (optional)
                    })
                    .then(editor => {
                        editors[id] = editor;
                    })
                    .catch(error => {
                        console.error('CKEditor init error for #' + id, error);
                    });
            });

            // prevent double submit
            const form = document.getElementById('subcategoryCreateForm');
            const submitBtn = document.getElementById('submitBtn');
            if (form && submitBtn) {
                form.addEventListener('submit', function() {
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Saving...';
                });
            }

        })();
    </script>
@endsection
