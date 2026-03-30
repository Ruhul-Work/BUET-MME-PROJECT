@extends('backend.layouts.master')

@section('meta')
    <title>Edit Academic</title>
@endsection

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <div>
            <h6 class="fw-semibold mb-0">Edit Academic</h6>
            <p class="text-muted m-0">Update academic</p>
        </div>
        {{-- <div>
            <a href="{{ route('academic.index') }}" class="btn btn-sm btn-outline-primary">
                <iconify-icon icon="ic:baseline-keyboard-backspace" class="me-1"></iconify-icon> Back to list
            </a>
        </div> --}}
        <div>
            <a href="{{ route('academic.index') }}" class="btn btn-sm btn-outline-primary"
                style="height:32px; display:flex; align-items:center;">
                <iconify-icon icon="ic:baseline-keyboard-backspace" class="me-1" width="18"></iconify-icon>
                Back to list
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header py-16 px-24 border-0">
            <h5 class="card-title mb-0">Academic Edit Form</h5>
        </div>

        <div class="card-body p-24">
            <form id="academicEditForm" action="{{ route('academic.update', $academic->id) }}" method="post"
                enctype="multipart/form-data" novalidate>
                @csrf
                @method('PUT')

                <div class="row">
                    {{-- name --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name"
                            class="form-control radius-8 @error('name') is-invalid @enderror"
                            placeholder="enter academic name" value="{{ old('name', $academic->name) }}" required>
                        <div class="invalid-feedback d-block name-error"
                            style="{{ $errors->has('name') ? '' : 'display:none' }}">
                            {{ $errors->first('name') }}
                        </div>
                    </div>

                    {{-- slug --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Slug</label>
                        <input type="slug" name="slug"
                            class="form-control radius-8 @error('slug') is-invalid @enderror"
                            value="{{ old('slug', $academic->slug) }}">
                        <div class="invalid-feedback d-block slug-error"
                            style="{{ $errors->has('slug') ? '' : 'display:none' }}">
                            {{ $errors->first('slug') }}
                        </div>
                    </div>

                    {{-- Category --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">
                            Category <span class="text-danger">*</span>
                        </label>

                        <select name="category_id"
                            class="form-control radius-8 js-s2 @error('category_id') is-invalid @enderror" required>
                            <option value="">Select Category</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $academic->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->title }}
                                </option>
                            @endforeach
                        </select>

                        @error('category_id')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Sub Category --}}
                    {{-- <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Subcategory </label>

                        <select id="subcat-select" name="sub_categories[]" multiple data-url="{{ route('academic.select2') }}"
                            class="form-control radius-8 js-s2-ajax @error('sub_categories') is-invalid @enderror">
                            <option value="">Select Sub Category</option>

                            @php

                                $selectedSubs = old('sub_categories', $academic->subCategories->pluck('id')->toArray());
                            @endphp

                        </select>

                        <div class="invalid-feedback d-block sub_categories-error"
                            style="{{ $errors->has('sub_categories') ? '' : 'display:none' }}">
                            {{ $errors->first('sub_categories') }}
                        </div>
                    </div> --}}

                    {{-- Courses --}}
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

                    {{-- image --}}
                    <div class="col-12 mb-20">
                        <label class="form-label text-sm mb-8">Image</label>
                        <input type="file" name="image" id="imageInput"
                            class="form-control radius-8 @error('image') is-invalid @enderror" accept="image/*">
                        <div class="invalid-feedback d-block image-error"
                            style="{{ $errors->has('image') ? '' : 'display:none' }}">
                            {{ $errors->first('image') }}
                        </div>

                        <div class="mt-2">
                            @if (!empty($academic->image))
                                <img id="imagePreview"
                                    src="{{ function_exists('image') ? image($academic->image) : asset($academic->image) }}"
                                    alt="preview" class="h-auto rounded" style="max-height:160px; object-fit:cover;">
                            @else
                                <img id="imagePreview" src="#" alt="preview" class="d-none h-auto rounded"
                                    style="max-height:160px; object-fit:cover;">
                            @endif
                        </div>

                        <div class="form-text small">Allowed: jpg, png, jpeg. Max size depends on server config (e.g. 4MB).
                        </div>
                    </div>


                    {{-- Syllabus --}}
                    <div class="col-12">
                        <label class="form-label">Academic Information</label>
                        <textarea name="syllabus" id="syllabus" rows="6" class="form-control @error('syllabus') is-invalid @enderror"
                            placeholder="information...">{!! old('syllabus', $academic->syllabus) !!}</textarea>

                        @error('syllabus')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Pre-requisites --}}
                    <div class="col-12">
                        <label class="form-label">Academic Description</label>
                        <textarea name="pre_requisites" id="pre_requisites" rows="6"
                            class="form-control @error('pre_requisites') is-invalid @enderror" placeholder="Description">{!! old('pre_requisites', $academic->pre_requisites) !!}</textarea>

                        @error('pre_requisites')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-12 d-flex gap-2 mt-3">
                    <a href="{{ route('academic.index') }}"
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

            const titleInput = document.querySelector('[name="name"]');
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
            const editorFields = ['syllabus', 'pre_requisites'];
            const editors = {};

            editorFields.forEach(id => {
                const textarea = document.getElementById(id);
                if (!textarea) return;

                ClassicEditor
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
                        }
                    })
                    .then(editor => {
                        editors[id] = editor;
                    })
                    .catch(error => {
                        console.error('CKEditor init error for #' + id, error);
                    });
            });

            // prevent double submit
            const form = document.getElementById('academicEditForm');
            const submitBtn = document.getElementById('submitBtn');
            if (form && submitBtn) {
                form.addEventListener('submit', function() {
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Updating...';
                });
            }
        })();
    </script>

    {{-- Dependent subCategory for Category (AJAX) --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const categorySelect = document.getElementById('category-select');
            const subcatSelect = document.getElementById('subcat-select');

            // old() (validation) fallback or existing academic values
            const oldCategory = {!! json_encode(old('categories', $academic->categories ?? null)) !!};
            const oldSubcat = {!! json_encode(old('sub_categories', $academic->sub_categories ?? null)) !!};

            function resetSubcats() {
                subcatSelect.innerHTML = '<option value="">Select Sub Category</option>';
                subcatSelect.value = '';
                subcatSelect.disabled = true;
            }

            async function loadSubcategories(categoryId, selectOld = false) {
                if (!categoryId) {
                    resetSubcats();
                    return;
                }

                subcatSelect.disabled = true;
                subcatSelect.innerHTML = '<option>Loading...</option>';

                try {
                    // use url() base + categoryId to avoid UrlGenerationException
                    const res = await fetch("{{ url('academic/academics/subcategories') }}/" + categoryId, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    });

                    if (!res.ok) throw new Error('Network response was not ok');

                    const data = await res.json();

                    let options = '<option value="">Select Sub Category</option>';
                    data.forEach(item => {
                        const selected = selectOld && oldSubcat && parseInt(oldSubcat) === item.id ?
                            ' selected' : '';
                        options += `<option value="${item.id}"${selected}>${item.title}</option>`;
                    });

                    subcatSelect.innerHTML = options;
                    subcatSelect.disabled = false;

                } catch (err) {
                    console.error('Could not load subcategories', err);
                    subcatSelect.innerHTML = '<option value="">Could not load</option>';
                    subcatSelect.disabled = true;
                }
            }

            // on user change
            categorySelect.addEventListener('change', function(e) {
                loadSubcategories(e.target.value, false);
            });

            // on page load - if there's an initial category (from old() or existing model) load and preselect
            const initialCategory = oldCategory || categorySelect.value;
            if (initialCategory) {
                // load and preselect oldSubcat if present
                loadSubcategories(initialCategory, true);
                if (oldCategory) categorySelect.value = initialCategory;
            } else {
                resetSubcats();
            }
        });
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
