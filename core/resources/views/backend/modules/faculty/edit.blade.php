@extends('backend.layouts.master')

@section('meta')
    <title>Edit Faculty</title>
@endsection

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <div>
            <h6 class="fw-semibold mb-0">Edit Faculty</h6>
            <p class="text-muted m-0">Update faculty details</p>
        </div>
        <div>
            <a href="{{ route('faculty.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="ri-arrow-left-line"></i> Back to list
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header py-16 px-24 border-0">
            <h5 class="card-title mb-0">Faculty Edit Form</h5>
        </div>

        <div class="card-body p-24">
            <form id="facultyEditForm" action="{{ route('faculty.update', $faculty->id) }}" method="post"
                enctype="multipart/form-data" novalidate>
                @csrf
                @method('PUT')

                <div class="row">
                    {{-- name --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name"
                            class="form-control radius-8 @error('name') is-invalid @enderror" placeholder="e.g. John Doe"
                            value="{{ old('name', $faculty->name) }}" required>
                        <div class="invalid-feedback d-block name-error"
                            style="{{ $errors->has('name') ? '' : 'display:none' }}">
                            {{ $errors->first('name') }}
                        </div>
                    </div>

                    {{-- email --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Email</label>
                        <input type="email" name="email"
                            class="form-control radius-8 @error('email') is-invalid @enderror"
                            placeholder="faculty@example.com" value="{{ old('email', $faculty->email) }}">
                        <div class="invalid-feedback d-block email-error"
                            style="{{ $errors->has('email') ? '' : 'display:none' }}">
                            {{ $errors->first('email') }}
                        </div>
                    </div>

                    {{-- phone --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Phone</label>
                        <input type="text" name="phone"
                            class="form-control radius-8 @error('phone') is-invalid @enderror" placeholder="+8801XXXXXXXXX"
                            value="{{ old('phone', $faculty->phone) }}">
                        <div class="invalid-feedback d-block phone-error"
                            style="{{ $errors->has('phone') ? '' : 'display:none' }}">
                            {{ $errors->first('phone') }}
                        </div>
                    </div>
                     {{-- Office Address --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Office Address <span class="text-danger">*</span></label>
                        <input type="text" name="address"
                            class="form-control radius-8 @error('address') is-invalid @enderror"
                            value="{{ old('address', $faculty->address) }}">
                        <div class="invalid-feedback d-block address-error"
                            style="{{ $errors->has('address') ? '' : 'display:none' }}">
                            {{ $errors->first('address') }}
                        </div>
                    </div>

                    {{-- education --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Education <span class="text-danger">*</span></label>
                        <input type="text" name="education"
                            class="form-control radius-8 @error('education') is-invalid @enderror"
                            value="{{ old('education', $faculty->education) }}">
                        <div class="invalid-feedback d-block education-error"
                            style="{{ $errors->has('education') ? '' : 'display:none' }}">
                            {{ $errors->first('education') }}
                        </div>
                    </div>

                    {{-- designation --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Designation <span class="text-danger">*</span></label>
                        <select name="faculty_designation_id" id="designation" class="form-control">
                            <option value="">-- Select Designation --</option>
                            @foreach ($designations as $designation)
                                <option value="{{ $designation->id }}"
                                    {{ old('faculty_designation_id', $faculty->faculty_designation_id) == $designation->id ? 'selected' : '' }}>
                                    {{ $designation->designation_name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback d-block name-error" style="display:none"></div>
                    </div>

                    {{-- biography --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label">Biography</label>
                        <textarea name="biography" id="biography" rows="6" class="form-control @error('biography') is-invalid @enderror"
                            placeholder="Full biography...">{!! clean(old('biography', $faculty->biography)) !!}</textarea>

                        @error('biography')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Courses --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Course <span class="text-danger">*</span></label>

                        <select id="course-select" name="courses[]" multiple
                            class="form-control radius-8 js-s2-ajax @error('courses') is-invalid @enderror">
                            <option value="">Select Course</option>

                            {{-- Pre-select existing courses --}}
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}" data-credit="{{ $course->credit }}"
                                    @if (in_array($course->id, (array) $selectedCourses)) selected @endif>
                                    {{ $course->title }} ({{ $course->credit }} Credits)
                                </option>
                            @endforeach
                        </select>

                        @error('courses')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- research_interest --}}
                    {{-- <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Research Interest</label>
                        <input type="text" name="research_interest"
                            class="form-control radius-8 @error('research_interest') is-invalid @enderror"
                            value="{{ old('research_interest', $faculty->research_interest) }}"
                            placeholder="e.g. Nanomaterials, AI">
                        <div class="invalid-feedback d-block research_interest-error"
                            style="{{ $errors->has('research_interest') ? '' : 'display:none' }}">
                            {{ $errors->first('research_interest') }}
                        </div>
                    </div> --}}



                    <div class="col-md-6 mb-20">
                        <label class="form-label">Research Interest</label>

                        <textarea name="research_interest" id="research_interest" rows="6"
                            class="form-control @error('research_interest') is-invalid @enderror" placeholder="Research Interest...">{!! clean(old('research_interest', $faculty->research_interest)) !!}</textarea>

                        @error('research_interest')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>


                    {{-- Project --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label">Project</label>

                        <textarea name="project" id="project" rows="6" class="form-control @error('project') is-invalid @enderror"
                            placeholder="Full project...">{!! clean(old('project', $faculty->project)) !!}</textarea>

                        @error('project')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Publication --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label">Publication</label>

                        <textarea name="publication" id="publication" rows="6"
                            class="form-control @error('publication') is-invalid @enderror" placeholder="Full publication...">{!! clean(old('publication', $faculty->publication)) !!}</textarea>

                        @error('publication')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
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
                            @if (!empty($faculty->image))
                                <img id="imagePreview"
                                    src="{{ function_exists('image') ? image($faculty->image) : asset($faculty->image) }}"
                                    alt="preview" class="h-auto rounded" style="max-height:160px; object-fit:cover;">
                            @else
                                <img id="imagePreview" src="#" alt="preview" class="d-none h-auto rounded"
                                    style="max-height:160px; object-fit:cover;">
                            @endif
                        </div>

                        <div class="form-text small">Allowed: jpg, png, jpeg (size:400px*530px). Max size depends on server config (e.g. 4MB).
                        </div>
                    </div>

                    {{-- Social Media Links --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Facebook URL</label>
                        <input type="url" name="facebook"
                            class="form-control radius-8 @error('facebook') is-invalid @enderror" placeholder="e.g. https://facebook.com/username"
                            value="{{ old('facebook', $faculty->facebook) }}">
                        @error('facebook')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">LinkedIn URL</label>
                        <input type="url" name="linkedin"
                            class="form-control radius-8 @error('linkedin') is-invalid @enderror" placeholder="e.g. https://linkedin.com/in/username"
                            value="{{ old('linkedin', $faculty->linkedin) }}">
                        @error('linkedin')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Google Scholar URL</label>
                        <input type="url" name="google_scholar"
                            class="form-control radius-8 @error('google_scholar') is-invalid @enderror" placeholder="e.g. https://scholar.google.com/citations?user=..."
                            value="{{ old('google_scholar', $faculty->google_scholar) }}">
                        @error('google_scholar')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">ResearchGate URL</label>
                        <input type="url" name="researchgate"
                            class="form-control radius-8 @error('researchgate') is-invalid @enderror" placeholder="e.g. https://researchgate.net/profile/username"
                            value="{{ old('researchgate', $faculty->researchgate) }}">
                        @error('researchgate')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Sort Order</label>
                        <input type="number" name="sort_order"
                            class="form-control radius-8 @error('sort_order') is-invalid @enderror" placeholder="e.g. 1"
                            value="{{ old('sort_order', $faculty->sort_order) }}">
                        @error('sort_order')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Status</label>
                        <div class="form-switch switch-purple d-flex align-items-center gap-3">
                            <input class="form-check-input" type="checkbox" role="switch" id="on_leave" name="on_leave" value="1" {{ old('on_leave', $faculty->on_leave) ? 'checked' : '' }}>
                            <label class="form-check-label line-height-1 fw-medium text-secondary-light" for="on_leave">On Leave</label>
                        </div>
                    </div>
                </div>

                <div class="col-12 d-flex gap-2 mt-3">
                    <a href="{{ route('faculty.index') }}"
                        class="btn border border-danger-600 text-danger-600 px-40 py-11 radius-8">Cancel</a>
                    <button type="submit" class="btn btn-primary px-48 py-12 radius-8" id="submitBtn">Update</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('script')
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>


    <script>

 $('#designation').select2({
   // Ensure the dropdown is within the modal
    ajax: {
        url: '{{ route('designation.select2') }}',
        dataType: 'json',
        processResults: function (data) {
            console.log(data);
            return {
                results: data.results.map(item => ({
                    id: item.id,
                    text: item.text
                }))
            };
        }
    }
});
</script>
    <script>
        (function() {
            // image preview - if user selects a new one replace preview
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


            // CKEditor init for multiple fields
            const editorFields = ['biography', 'project', 'publication', 'research_interest'];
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
            const form = document.getElementById('facultyEditForm');
            const submitBtn = document.getElementById('submitBtn');
            if (form && submitBtn) {
                form.addEventListener('submit', function() {
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Updating...';
                });
            }
        })();
    </script>

    <script>
        window.S2.auto();
    </script>

    <script>
        $(document).ready(function() {
            $('.js-s2-ajax').select2({
                placeholder: "Select subCategory...",
                allowClear: true,
                width: '100%'
            });
        });
    </script>
@endsection
