@extends('backend.layouts.master')

@section('meta')
    <title>Edit Industry & Services</title>
@endsection

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <div>
            <h6 class="fw-semibold mb-0">Edit Industry & Services</h6>
            <p class="text-muted m-0">Update Industry & Services</p>
        </div>
        <div>
            <a href="{{ route('industryService.index') }}" class="btn btn-sm btn-outline-primary"
                style="height:32px; display:flex; align-items:center;">
                <iconify-icon icon="ic:baseline-keyboard-backspace" class="me-1" width="18"></iconify-icon>
                Back to list
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Industry & Services Edit Form</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('industryService.update', $industryservice->id) }}" method="POST"
                enctype="multipart/form-data" id="industryServicesEditForm">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title', $industryservice->title) }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- slug --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Slug</label>
                        <input type="slug" name="slug"
                            class="form-control radius-8 @error('slug') is-invalid @enderror"
                            value="{{ old('slug', $industryservice->slug) }}">
                        <div class="invalid-feedback d-block slug-error"
                            style="{{ $errors->has('slug') ? '' : 'display:none' }}">
                            {{ $errors->first('slug') }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Introduction</label>
                        <textarea name="introduction" id="introduction" rows="4"
                            class="form-control @error('introduction') is-invalid @enderror">{{ old('introduction', $industryservice->introduction) }}</textarea>
                        @error('introduction')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- consultancy --}}
                    <div class="col-md-6">
                        <label class="form-label">Consultancy</label>
                        <textarea name="consultancy" id="consultancy" rows="4"
                            class="form-control @error('consultancy') is-invalid @enderror">{{ old('consultancy', $industryservice->consultancy) }}</textarea>
                        @error('consultancy')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- contact --}}
                    <div class="col-md-6">
                        <label class="form-label">Contact</label>
                        <textarea name="contact" id="contact" rows="4" class="form-control @error('contact') is-invalid @enderror">{{ old('contact', $industryservice->contact) }}</textarea>
                        @error('contact')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Description --}}

                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" id="description" rows="6"
                            class="form-control @error('description') is-invalid @enderror" placeholder="Full description...">{{ old('description', $industryservice->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 d-flex gap-2 mt-3">
                        <a href="{{ route('industryService.index') }}"
                            class="btn border border-danger-600 text-danger-600 px-40 py-11 radius-8">Cancel</a>
                        <button type="submit" class="btn btn-primary px-48 py-12 radius-8" id="submitBtn">Update</button>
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


            // CKEditor init for multiple fields
            const editorFields = ['description', 'introduction', 'consultancy', 'contact'];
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
            const form = document.getElementById('industryServicesEditForm');
            const submitBtn = document.getElementById('submitBtn');
            if (form && submitBtn) {
                form.addEventListener('submit', function(e) {
                    // update underlying textareas with editor data
                    Object.values(editors).forEach(ed => {
                        try {
                            ed.updateSourceElement();
                        } catch (err) {
                            /* ignore */
                        }
                    });

                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Updating...';
                });
            }
        })();
    </script>
@endsection
