@extends('backend.layouts.master')

@section('meta')
    <title>Create Partner</title>
@endsection

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <div>
            <h6 class="fw-semibold mb-0">Add Partner</h6>
            <p class="text-muted m-0">Create new Partner</p>
        </div>
        <div>
            <a href="{{ route('partners.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="ri-arrow-left-line"></i> Back to list
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header py-16 px-24 border-0">
            <h5 class="card-title mb-0">Partner Form</h5>
        </div>

        <div class="card-body p-24">
            <form id="partnerCreateForm" action="{{ route('partners.store') }}" method="post" enctype="multipart/form-data"
                novalidate>
                @csrf

                <div class="row">
                    {{-- name --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name"
                            class="form-control radius-8 @error('name') is-invalid @enderror" placeholder="e.g. abc"
                            value="{{ old('name') }}">
                        <div class="invalid-feedback d-block name-error"
                            style="{{ $errors->has('name') ? '' : 'display:none' }}">
                            {{ $errors->first('name') }}
                        </div>
                    </div>

                    {{-- logo --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Logo</label>
                        <input type="file" name="logo" id="logoInput"
                            class="form-control radius-8 @error('logo') is-invalid @enderror" accept="logo/*">
                        <div class="invalid-feedback d-block logo-error"
                            style="{{ $errors->has('logo') ? '' : 'display:none' }}">
                            {{ $errors->first('logo') }}
                        </div>

                        <div class="mt-2">
                            <img id="logoPreview" src="#" alt="preview" class="d-none h-auto rounded"
                                style="max-height:100px; object-fit:cover;">
                        </div>

                        <div class="form-text small">Allowed: jpg, png, jpeg. Max size depends on server config (e.g. 4MB).
                        </div>
                    </div>

                    {{-- link --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Link <span class="text-danger">*</span></label>

                        <input type="url" name="link"
                            class="form-control radius-8 @error('link') is-invalid @enderror"
                            placeholder="https://example.com" value="{{ old('link') }}">

                        <div class="invalid-feedback d-block link-error"
                            style="{{ $errors->has('link') ? '' : 'display:none' }}">
                            {{ $errors->first('link') }}
                        </div>
                    </div>


                     {{-- country --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Country <span class="text-danger">*</span></label>

                        <input type="url" name="country"
                            class="form-control radius-8 @error('country') is-invalid @enderror"
                            placeholder="Country Name" value="{{ old('country') }}">

                        <div class="invalid-feedback d-block link-error"
                            style="{{ $errors->has('country') ? '' : 'display:none' }}">
                            {{ $errors->first('country') }}
                        </div>
                    </div>


                    {{-- Description --}}
                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" id="description" rows="6"
                            class="form-control @error('description') is-invalid @enderror" placeholder="Full description...">{!! clean(old('description')) !!}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex align-items justify-content gap-3 mt-16">
                    <a href="{{ route('partners.index') }}"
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
            // image preview
            const imageInput = document.getElementById('logoInput');
            const imagePreview = document.getElementById('logoPreview');

            if (logoInput) {
                logoInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (!file) {
                        logoPreview.src = '#';
                        logoPreview.classList.add('d-none');
                        return;
                    }
                    const reader = new FileReader();
                    reader.onload = function(ev) {
                        logoPreview.src = ev.target.result;
                        logoPreview.classList.remove('d-none');
                    };
                    reader.readAsDataURL(file);
                });
            }

            // CKEditor init for multiple fields
            const editorFields = ['description', 'current_works', 'future_works', 'specialised_equipment'];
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
            const form = document.getElementById('partnerCreateForm');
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
