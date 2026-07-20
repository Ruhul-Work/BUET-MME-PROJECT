@extends('backend.layouts.master')

@section('meta')
    <title>Create News & Events</title>
@endsection

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <div>
            <h6 class="fw-semibold mb-0">Add News & Events </h6>
            <p class="text-muted m-0">Create News & Events entry</p>
        </div>
        <div>
            <a href="{{ route('news.index') }}" class="btn btn-sm btn-outline-primary"
                style="height:32px; display:flex; align-items:center;">
                <iconify-icon icon="ic:baseline-keyboard-backspace" class="me-1" width="18"></iconify-icon>
                Back to list
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header py-16 px-24 border-0">
            <h5 class="card-title mb-0">News & Events Form</h5>
        </div>

        <div class="card-body p-24">
            <form id="newsCreateForm" action="{{ route('news.store') }}" method="post" enctype="multipart/form-data"
                novalidate>
                @csrf

                <div class="row">
                    {{-- event_type --}}
                    <div class="col-md-3 mb-20">
                        <label class="form-label text-sm mb-8">Event Type</label>
                        <select name="event_type" class="form-control">
                            <option value="">-- Select Event Type --</option>
                            <option value="Archive"
                                {{ old('event_type', $news->event_type ?? '') == 'Archive' ? 'selected' : '' }}>
                                Archive
                            </option>
                            <option value="Ongoing"
                                {{ old('event_type', $news->event_type ?? '') == 'Ongoing' ? 'selected' : '' }}>
                                Ongoing
                            </option>
                            <option value="Upcoming"
                                {{ old('event_type', $news->event_type ?? '') == 'Upcoming' ? 'selected' : '' }}>
                                Upcoming
                            </option>
                        </select>
                    </div>

                    {{-- title --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title"
                            class="form-control radius-8 @error('title') is-invalid @enderror" placeholder="e.g. title"
                            value="{{ old('title') }}">
                        <div class="invalid-feedback d-block title-error"
                            style="{{ $errors->has('title') ? '' : 'display:none' }}">
                            {{ $errors->first('title') }}
                        </div>
                    </div>

                    {{-- Location --}}
                    <div class="col-md-3 mb-20">
                        <label class="form-label text-sm mb-8">Location</label>
                        <input type="text" name="location"
                            class="form-control radius-8 @error('location') is-invalid @enderror"
                            placeholder="Enter location" value="{{ old('location') }}">
                        <div class="invalid-feedback d-block location-error"
                            style="{{ $errors->has('location') ? '' : 'display:none' }}">
                            {{ $errors->first('location') }}
                        </div>
                    </div>


                    {{-- Start Date --}}

                    <div class="row">
                        <div class="col-md-6 mb-20">
                            <label class="form-label text-sm mb-8">Start Date</label>
                            <input type="date" name="start_date"
                                class="form-control radius-8 @error('start_date') is-invalid @enderror"
                                value="{{ old('start_date') }}">
                            <div class="invalid-feedback d-block start-date-error"
                                style="{{ $errors->has('start_date') ? '' : 'display:none' }}">
                                {{ $errors->first('start_date') }}
                            </div>
                        </div>

                        {{-- End Date --}}

                        <div class="col-md-6 mb-20">
                            <label class="form-label text-sm mb-8">End Date</label>
                            <input type="date" name="end_date"
                                class="form-control radius-8 @error('end_date') is-invalid @enderror"
                                value="{{ old('end_date') }}">
                            <div class="invalid-feedback d-block end-date-error"
                                style="{{ $errors->has('end_date') ? '' : 'display:none' }}">
                                {{ $errors->first('end_date') }}
                            </div>
                        </div>
                    </div>


                    {{-- Start Time --}}
                    <div class="row">
                        <div class="col-md-6 mb-20">
                            <label class="form-label text-sm mb-8">Start Time</label>
                            <input type="time" name="start_time"
                                class="form-control radius-8 @error('start_time') is-invalid @enderror"
                                value="{{ old('start_time') }}">
                            <div class="invalid-feedback d-block start-time-error"
                                style="{{ $errors->has('start_time') ? '' : 'display:none' }}">
                                {{ $errors->first('start_time') }}
                            </div>
                        </div>

                        {{-- End Time --}}
                        <div class="col-md-6 mb-20">
                            <label class="form-label text-sm mb-8">End Time</label>
                            <input type="time" name="end_time"
                                class="form-control radius-8 @error('end_time') is-invalid @enderror"
                                value="{{ old('end_time') }}">
                            <div class="invalid-feedback d-block end-time-error"
                                style="{{ $errors->has('end_time') ? '' : 'display:none' }}">
                                {{ $errors->first('end_time') }}
                            </div>
                        </div>
                    </div>


                    {{-- description --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label">Description</label>
                        <textarea name="description" id="description" rows="6"
                            class="form-control @error('description') is-invalid @enderror" placeholder="Full description...">{!! clean(old('description')) !!}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- image --}}
                    {{-- <div class="col-12 mb-20">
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

                        <div class="form-text small">Allowed: jpg, png, jpeg. Max size depends on server config.
                        </div>
                    </div> --}}

                    <div class="col-md-6 mb-3">
                        <!-- Image Upload -->
                        <div class="col-lg-12 col-sm-12" id="imageUploadWrap">
                            <div class="mb-3">
                                <label class="form-label">Upload Image(s)</label>
                                <!-- Drop Zone -->
                                <div id="dropZone" class="drop-zone">
                                    <p>Drag & Drop or Click to Upload Images</p>
                                    <input type="file" id="imageInput" name="image[]" accept="image/*" multiple hidden>
                                </div>

                                <!-- Preview -->
                                <div id="imagePreview" class="d-flex flex-wrap mt-2"></div>

                            </div>
                        </div>
                    </div>


                </div>

                <div class="col-12 d-flex gap-2 mt-3">
                    <a href="{{ route('news.index') }}"
                        class="btn border border-danger-600 text-danger-600 px-40 py-11 radius-8">Cancel</a>
                    <button type="submit" class="btn btn-primary px-48 py-12 radius-8" id="submitBtn">Save</button>
                </div>

            </form>
        </div>
    </div>
@endsection

@section('script')
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <script src="assets/plugins/fileupload/fileupload.min.js" type="e20f7ed56361c92f3ce34ef1-text/javascript"></script>
    <script src="{{ asset('theme/admin/assets/plugins/fileupload/spartan-multi-image-picker-min.js') }}"
        type="text/javascript"></script>
    <script>
        (function() {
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
            const form = document.getElementById('newsCreateForm');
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

        .drop-zone {
            border: 2px dashed #ccc;
            padding: 20px;
            text-align: center;
            cursor: pointer;
        }

        .drop-zone.dragover {
            border-color: #007bff;
            background-color: #f8f9fa;
        }
        .image-wrapper {
            position: relative;
            display: inline-block;
            width: 120px;
            height: 120px;
            margin: 5px;
        }

        #imagePreview img {
            max-width: 120px;
            max-height: 120px;
            margin: 5px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }
    </style>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const dropZone = document.getElementById("dropZone");
            const imageInput = document.getElementById("imageInput");
            const imagePreview = document.getElementById("imagePreview");

            function refreshFileList(excludeFile) {
                const dt = new DataTransfer();
                Array.from(imageInput.files).forEach(f => {
                    if (!excludeFile || f.name !== excludeFile.name) dt.items.add(f);
                });
                imageInput.files = dt.files;
            }

            function handleFiles(files) {
                Array.from(files).forEach(file => {
                    if (!file.type.startsWith("image/")) return;
                    const reader = new FileReader();
                    reader.onload = e => {
                        const wrapper = document.createElement("div");
                        wrapper.className = "image-wrapper";
                        wrapper.style.position = "relative";
                        wrapper.style.display = "inline-block";
                        wrapper.style.margin = "5px";

                        const img = document.createElement("img");
                        img.src = e.target.result;

                        const removeBtn = document.createElement("button");
                        removeBtn.type = "button";
                        removeBtn.innerHTML = "&times;";
                        Object.assign(removeBtn.style, {
                            position: "absolute",
                            top: "4px",
                            right: "4px",
                            background: "rgba(0,0,0,0.6)",
                            color: "#fff",
                            border: "none",
                            borderRadius: "50%",
                            width: "22px",
                            height: "22px",
                            cursor: "pointer",
                            display: "flex",
                            alignItems: "center",
                            justifyContent: "center"
                        });

                        removeBtn.addEventListener("click", () => {
                            wrapper.remove();
                            refreshFileList(file);
                        });

                        wrapper.appendChild(img);
                        wrapper.appendChild(removeBtn);
                        imagePreview.appendChild(wrapper);
                    };
                    reader.readAsDataURL(file);
                });
            }

            // Click to open file dialog
            dropZone.addEventListener("click", () => imageInput.click());

            // When file selected
            imageInput.addEventListener("change", () => handleFiles(imageInput.files));

            // Drag & Drop events
            dropZone.addEventListener("dragover", e => {
                e.preventDefault();
                dropZone.classList.add("dragover");
            });
            dropZone.addEventListener("dragleave", () => dropZone.classList.remove("dragover"));
            dropZone.addEventListener("drop", e => {
                e.preventDefault();
                dropZone.classList.remove("dragover");

                handleFiles(e.dataTransfer.files);

                const dt = new DataTransfer();
                Array.from(imageInput.files).forEach(f => dt.items.add(f));
                Array.from(e.dataTransfer.files).forEach(f => dt.items.add(f));
                imageInput.files = dt.files;
            });
        });

        $(document).ready(function() {
            $("#imageInput").spartanMultiImagePicker({
                fieldName: 'image[]',
                //maxCount: 12, 
                rowHeight: '150px',
                groupClassName: 'col',
                //maxFileSize: 5120, 
                dropFileLabel: "Drop Here",

                onExtensionErr: function(index, file) {
                    console.log(index, file, 'extension err');
                    alert('Invalid file type. Allowed: jpg, jpeg, png, gif, webp');
                },
                onSizeErr: function(index, file) {
                    console.log(index, file, 'file size too big');
                    alert('File size too big! Max: 5MB');
                }
            });


        });
    </script>
@endsection
