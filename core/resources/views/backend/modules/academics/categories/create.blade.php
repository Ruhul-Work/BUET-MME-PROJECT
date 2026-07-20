@extends('backend.layouts.master')

@section('meta')
    <title>Create Category</title>
@endsection

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <div>
            <h6 class="fw-semibold mb-0">Add Category</h6>
            <p class="text-muted m-0">Create a new Category entry</p>
        </div>
        <div>
            <a href="{{ route('category.index') }}" class="btn btn-sm btn-outline-primary"
                style="height:32px; display:flex; align-items:center;">
                <iconify-icon icon="ic:baseline-keyboard-backspace" class="me-1" width="18"></iconify-icon>
                Back to list
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header py-16 px-24 border-0">
            <h5 class="card-title mb-0">Category Form</h5>
        </div>

        <div class="card-body p-24">
            <form id="categoryCreateForm" action="{{ route('category.store') }}" method="post"
                enctype="multipart/form-data">
                @csrf

                <div class="row">
                    {{-- title --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title"
                            class="form-control radius-8 @error('title') is-invalid @enderror" placeholder="e.g. John Doe"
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
                            class="form-control radius-8 @error('slug') is-invalid @enderror" value="{{ old('slug') }}">
                        <div class="invalid-feedback d-block slug-error"
                            style="{{ $errors->has('slug') ? '' : 'display:none' }}">
                            {{ $errors->first('slug') }}
                        </div>
                    </div>

                    {{-- image --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Image</label>
                        <input type="file" name="image" id="imageInput"
                            class="form-control radius-8 @error('image') is-invalid @enderror" accept="image/*">
                        <div class="invalid-feedback d-block image-error"
                            style="{{ $errors->has('image') ? '' : 'display:none' }}">
                            {{ $errors->first('image') }}
                        </div>

                        <div class="mt-2">
                            <img id="imagePreview" src="#" alt="preview" class="d-none h-auto rounded"
                                style="max-height:100px; object-fit:cover;">
                        </div>

                        <div class="form-text small">Allowed: jpg, png, jpeg. Max size depends on server config (e.g. 4MB).
                        </div>
                    </div>

                    {{-- icon --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Icon (Image)</label>
                        <input type="file" name="icon" id="iconInput"
                            class="form-control radius-8 @error('icon') is-invalid @enderror" accept="image/*">
                        <div class="invalid-feedback d-block icon-error"
                            style="{{ $errors->has('icon') ? '' : 'display:none' }}">
                            {{ $errors->first('icon') }}
                        </div>

                        <div class="mt-2">
                            <img id="iconPreview" src="#" alt="preview" class="d-none h-auto rounded"
                                style="max-height:80px; object-fit:contain;">
                        </div>

                        <div class="form-text small">Preferred format: SVG or PNG transparent.</div>
                    </div>


                    </div>

                    {{-- short description --}}
                    <div class="col-12 mb-20">
                        <label class="form-label text-sm mb-8">Short Description</label>
                        <textarea name="short_description" rows="3"
                            class="form-control radius-8 @error('short_description') is-invalid @enderror" placeholder="Brief summary for cards...">{{ old('short_description') }}</textarea>
                        @error('short_description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- description --}}
                    <div class="col-12 mb-20">
                        <label class="form-label text-sm mb-8">Description</label>
                        <textarea name="description" id="description" rows="6"
                            class="form-control @error('description') is-invalid @enderror" placeholder="Full description...">{!! clean(old('description')) !!}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- status --}}
                    <div class="col-12 mb-8">
                        <label class="form-label text-sm mb-8">Status</label>

                        <div class="form-switch switch-purple d-flex align-items-center gap-3">
                            <input type="hidden" name="status" value="0">

                            <input class="form-check-input" type="checkbox" name="status" value="1"
                                id="categoryIsActive" {{ old('status', 1) == 1 ? 'checked' : '' }}>

                            <label class="form-check-label" for="categoryIsActive">
                                Enable this Category
                            </label>
                        </div>

                        <div class="invalid-feedback d-block status-error"
                            style="{{ $errors->has('status') ? '' : 'display:none' }}">
                            {{ $errors->first('status') }}
                        </div>
                    </div>
                </div>

                <div class="col-12 d-flex gap-2 mt-3">
                    <a href="{{ route('category.index') }}"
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

            const imageInput = document.getElementById('imageInput');
            const imagePreview = document.getElementById('imagePreview');

            if (imageInput) {
                imageInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (!file) {
                        imagePreview.src = '#';
                        imagePreview.classList.add('d-none');
                        return;
                    }
                    const reader = new FileReader();
                    reader.onload = function(ev) {
                        imagePreview.src = ev.target.result;
                        imagePreview.classList.remove('d-none');
                    };
                    reader.readAsDataURL(file);
                });
            }

            const iconInput = document.getElementById('iconInput');
            const iconPreview = document.getElementById('iconPreview');

            if (iconInput) {
                iconInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (!file) {
                        iconPreview.src = '#';
                        iconPreview.classList.add('d-none');
                        return;
                    }
                    const reader = new FileReader();
                    reader.onload = function(ev) {
                        iconPreview.src = ev.target.result;
                        iconPreview.classList.remove('d-none');
                    };
                    reader.readAsDataURL(file);
                });
            }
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
            const form = document.getElementById('categoryCreateForm');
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
