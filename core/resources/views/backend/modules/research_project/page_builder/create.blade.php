@extends('backend.layouts.master')

@section('meta')
    <title>Create Custom Research Page</title>
@endsection

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <div>
            <h6 class="fw-semibold mb-0">Add Custom Research Page</h6>
            <p class="text-muted m-0">Create a new Custom Research Page</p>
        </div>
        <div>
            <a href="{{ route('research.page.index') }}" class="btn btn-sm btn-outline-secondary">
                <iconify-icon icon="ic:baseline-keyboard-backspace" class="me-1"></iconify-icon> Back to list
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Research Page Builder</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('research.page.store') }}" method="POST" enctype="multipart/form-data"
                id="ResearchPageCreateForm">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Menu Title <span class="text-danger">*</span></label>
                        <input type="text" name="menu_title"
                            class="form-control @error('menu_title') is-invalid @enderror" value="{{ old('menu_title') }}"
                            required>
                        @error('menu_title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Page Title <span class="text-danger">*</span></label>
                        <input type="text" name="page_title"
                            class="form-control @error('page_title') is-invalid @enderror" value="{{ old('page_title') }}"
                            required>
                        @error('page_title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Slug <span class="text-danger">*</span></label>
                        <input type="text" name="slug"
                            class="form-control radius-8 @error('slug') is-invalid @enderror" value="{{ old('slug') }}">
                        <div class="invalid-feedback d-block slug-error"
                            style="{{ $errors->has('slug') ? '' : 'display:none' }}">
                            {{ $errors->first('slug') }}
                        </div>
                    </div>

                    {{-- status --}}
                    <div class="col-md-6 mb-8">
                        <label for="status" class="form-label text-sm mb-8">
                            Status
                        </label>

                        <select name="status" id="status"
                            class="form-select {{ $errors->has('status') ? 'is-invalid' : '' }}">

                            <option value="" disabled {{ old('status') === null ? 'selected' : '' }}>
                                -- Select Status --
                            </option>

                            <option value="1" {{ old('status', 1) == 1 ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="0" {{ old('status') === '0' ? 'selected' : '' }}>
                                Inactive
                            </option>

                        </select>

                        @if ($errors->has('status'))
                            <div class="invalid-feedback d-block">
                                {{ $errors->first('status') }}
                            </div>
                        @endif
                    </div>


                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" id="description" rows="6"
                            class="form-control @error('description') is-invalid @enderror" placeholder="Full description...">{!! clean(old('description')) !!}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 d-flex gap-2 mt-3">
                        <a href="{{ route('defense.research.index') }}"
                            class="btn border border-danger-600 text-danger-600 px-40 py-11 radius-8">Cancel</a>
                        <button type="submit" class="btn btn-primary px-48 py-12 radius-8" id="submitBtn">Save</button>
                    </div>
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

            const titleInput = document.querySelector('[name="menu_title"]');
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
            const form = document.getElementById('ResearchPageCreateForm');
            const submitBtn = document.getElementById('submitBtn');
            if (form && submitBtn) {
                form.addEventListener('submit', function() {
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Saving...';
                });
            }
        })();
    </script>

    {{-- image --}}

    <style>
        .star-sign {
            color: red;
            font-weight: bold;
        }
    </style>
@endsection
