@extends('backend.layouts.master')

@section('meta')
    <title>Edit Staff</title>
@endsection

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <div>
            <h6 class="fw-semibold mb-0">Edit Staff</h6>
            <p class="text-muted m-0">Update staff details</p>
        </div>
        <div>
            <a href="{{ route('staff.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="ri-arrow-left-line"></i> Back to list
            </a>
        </div>
    </div>

    <div class="card">
        <!-- <div class="card-header py-16 px-24 border-0">
            <h5 class="card-title mb-0">Staff Edit Form</h5>
        </div> -->

        <div class="card-body p-24">
            <form id="staffEditForm" action="{{ route('staff.update', $staff->id) }}" method="post"
                enctype="multipart/form-data" novalidate>
                @csrf
                @method('PUT')

                <div class="row">
                    {{-- name --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name"
                            class="form-control radius-8 @error('name') is-invalid @enderror" placeholder="e.g. John Doe"
                            value="{{ old('name', $staff->name) }}" required>
                        <div class="invalid-feedback d-block name-error"
                            style="{{ $errors->has('name') ? '' : 'display:none' }}">
                            {{ $errors->first('name') }}
                        </div>
                    </div>

                    {{-- type --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Type <span class="text-danger">*</span></label>
                        <select name="type" class="form-select radius-8 @error('type') is-invalid @enderror" required>
                            <option value="officer"
                                {{ old('type', $staff->type) === 'officer' ? 'selected' : '' }}>Officer</option>
                            <option value="staff" {{ old('type', $staff->type) === 'staff' ? 'selected' : '' }}>Staff
                            </option>
                        </select>
                        <div class="invalid-feedback d-block type-error"
                            style="{{ $errors->has('type') ? '' : 'display:none' }}">
                            {{ $errors->first('type') }}
                        </div>
                    </div>

                    {{-- education --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Education <span class="text-danger">*</span></label>
                        <input type="text" name="education"
                            class="form-control radius-8 @error('education') is-invalid @enderror"
                            value="{{ old('education', $staff->education) }}">
                        <div class="invalid-feedback d-block education-error"
                            style="{{ $errors->has('education') ? '' : 'display:none' }}">
                            {{ $errors->first('education') }}
                        </div>
                    </div>

                    {{-- designation --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Designation <span class="text-danger">*</span></label>
                        <input type="text" name="designation"
                            class="form-control radius-8 @error('designation') is-invalid @enderror"
                            value="{{ old('designation', $staff->designation) }}">
                        <div class="invalid-feedback d-block designation-error"
                            style="{{ $errors->has('designation') ? '' : 'display:none' }}">
                            {{ $errors->first('designation') }}
                        </div>
                    </div>

                    {{-- phone --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Phone</label>
                        <input type="text" name="phone"
                            class="form-control radius-8 @error('phone') is-invalid @enderror" placeholder="+8801XXXXXXXXX"
                            value="{{ old('phone', $staff->phone) }}">
                        <div class="invalid-feedback d-block phone-error"
                            style="{{ $errors->has('phone') ? '' : 'display:none' }}">
                            {{ $errors->first('phone') }}
                        </div>
                    </div>

                    {{-- image --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Image</label>
                        <input type="file" name="image" id="imageInput"
                            class="form-control radius-8 @error('image') is-invalid @enderror">
                        <div class="invalid-feedback d-block image-error"
                            style="{{ $errors->has('image') ? '' : 'display:none' }}">
                            {{ $errors->first('image') }}
                        </div>

                        <div class="mt-2">
                            @if (!empty($staff->image))
                                <?php $imgUrl = function_exists('image') ? image($staff->image) : asset($staff->image); ?>
                                <img id="imagePreview" src="{{ $imgUrl }}" alt="preview" class=" h-auto rounded"
                                    style="max-height:100px; object-fit:cover;">
                            @else
                                <img id="imagePreview" src="#" alt="preview" class="d-none h-auto rounded"
                                    style="max-height:100px; object-fit:cover;">
                            @endif
                        </div>

                        <div class="form-text small">Allowed: jpg, png, jpeg. (size:400x530px). Max size: 2MB.</div>
                    </div>
                </div>

                <div class="col-12 d-flex gap-2 mt-3">
                    <a href="{{ route('staff.index') }}"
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
            const imageInput = document.getElementById('imageInput');
            const imagePreview = document.getElementById('imagePreview');

            if (imageInput) {
                imageInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (!file) return;
                    const reader = new FileReader();
                    reader.onload = function(ev) {
                        if (imagePreview) {
                            imagePreview.src = ev.target.result;
                            imagePreview.classList.remove('d-none');
                        }
                    };
                    reader.readAsDataURL(file);
                });
            }

            // prevent double submit
            const form = document.getElementById('staffEditForm');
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
