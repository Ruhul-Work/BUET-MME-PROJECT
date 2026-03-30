@extends('backend.layouts.master')

@section('meta')
    <title>Edit Partner</title>
@endsection

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <div>
            <h6 class="fw-semibold mb-0">Edit Partner</h6>
            <p class="text-muted m-0">Update Partner details</p>
        </div>
        <div>
            <a href="{{ route('partners.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="ri-arrow-left-line"></i> Back to list
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header py-16 px-24 border-0">
            <h5 class="card-title mb-0">Partner Edit Form</h5>
        </div>

        <div class="card-body p-24">
            <form id="partnerEditForm" action="{{ route('partners.update', $partner->id) }}" method="post"
                enctype="multipart/form-data" novalidate>
                @csrf
                @method('PUT')

                <div class="row">
                    {{-- name --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name"
                            class="form-control radius-8 @error('name') is-invalid @enderror" placeholder="e.g. John Doe"
                            value="{{ old('name', $partner->name) }}" required>
                        <div class="invalid-feedback d-block name-error"
                            style="{{ $errors->has('name') ? '' : 'display:none' }}">
                            {{ $errors->first('name') }}
                        </div>
                    </div>

                    {{-- logo --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Logo</label>
                        <input type="file" name="logo" id="logoInput"
                            class="form-control radius-8 @error('logo') is-invalid @enderror">
                        <div class="invalid-feedback d-block logo-error"
                            style="{{ $errors->has('logo') ? '' : 'display:none' }}">
                            {{ $errors->first('logo') }}
                        </div>

                        <div class="mt-2">
                            @if (!empty($partner->logo))
                                <?php $logoUrl = function_exists('logo') ? image($partner->logo) : asset($partner->logo); ?>
                                <img id="logoPreview" src="{{ $logoUrl }}" alt="preview" class=" h-auto rounded"
                                    style="max-height:100px; object-fit:cover;">
                            @else
                                <img id="logoPreview" src="#" alt="preview" class="d-none h-auto rounded"
                                    style="max-height:100px; object-fit:cover;">
                            @endif
                        </div>

                        <div class="form-text small">Allowed: jpg, png, jpeg. Max size depends on server config (e.g. 4MB).
                        </div>
                    </div>

                    {{-- Link --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Link <span class="text-danger">*</span></label>
                        <input type="text" name="link"
                            class="form-control radius-8 @error('link') is-invalid @enderror"
                            value="{{ old('link', $partner->link) }}">
                        <div class="invalid-feedback d-block link-error"
                            style="{{ $errors->has('link') ? '' : 'display:none' }}">
                            {{ $errors->first('link') }}
                        </div>
                    </div>


                     {{-- country --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Country <span class="text-danger">*</span></label>
                        <input type="text" name="country"
                            class="form-control radius-8 @error('country') is-invalid @enderror"
                            value="{{ old('country', $partner->country) }}">
                        <div class="invalid-feedback d-block link-error"
                            style="{{ $errors->has('country') ? '' : 'display:none' }}">
                            {{ $errors->first('country') }}
                        </div>
                    </div>

                    {{-- Description --}}
                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" id="description" rows="6"
                            class="form-control @error('description') is-invalid @enderror" placeholder="Full description...">{{ old('description', strip_tags($partner->description)) }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-12 d-flex gap-2 mt-3">
                    <a href="{{ route('partners.index') }}"
                        class="btn border border-danger-600 text-danger-600 px-40 py-11 radius-8">Cancel</a>
                    <button type="submit" class="btn btn-primary px-48 py-12 radius-8" id="submitBtn">Update</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('script')
    <script>
        (function() {
            // image preview - replace existing preview if user selects new file
            const imageInput = document.getElementById('logoInput');
            const imagePreview = document.getElementById('logoPreview');

            if (imageInput) {
                imageInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (!file) return;
                    const reader = new FileReader();
                    reader.onload = function(ev) {
                        if (logoPreview) {
                            logoPreview.src = ev.target.result;
                            logoPreview.classList.remove('d-none');
                        }
                    };
                    reader.readAsDataURL(file);
                });
            }

            // prevent double submit
            const form = document.getElementById('partnerEditForm');
            const submitBtn = document.getElementById('submitBtn');
            if (form && submitBtn) {
                form.addEventListener('submit', function() {
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Updating...';
                });
            }
        })();
    </script>
@endsection
