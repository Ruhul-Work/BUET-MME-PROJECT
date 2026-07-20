@extends('backend.layouts.master')

@section('meta')
    <title>Create Research</title>
@endsection

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <div>
            <h6 class="fw-semibold mb-0">Add Research</h6>
            <p class="text-muted m-0">Create a new research / project entry</p>
        </div>
        <div>
            <a href="{{ route('defense.research.index') }}" class="btn btn-sm btn-outline-secondary">
                <iconify-icon icon="ic:baseline-keyboard-backspace" class="me-1"></iconify-icon> Back to list
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Research Form</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('defense.research.store') }}" method="POST" enctype="multipart/form-data"
                id="ResearchCreateForm">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title') }}" required>
                        @error('title')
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

                    <div class="col-md-6">
                        <label class="form-label">Current Works</label>
                        <textarea name="current_works" id="current_works" rows="4"
                            class="form-control @error('current_works') is-invalid @enderror" placeholder="Describe current works...">{{ old('current_works') }}</textarea>
                        @error('current_works')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Research Group</label>
                        <input type="text" name="research_group"
                            class="form-control @error('research_group') is-invalid @enderror"
                            value="{{ old('research_group') }}" placeholder="e.g. NanoMaterials Lab">
                        @error('research_group')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Future Works</label>
                        <textarea name="future_works" id="future_works" rows="4"
                            class="form-control @error('future_works') is-invalid @enderror" placeholder="Planned / future works...">{{ old('future_works') }}</textarea>
                        @error('future_works')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Specialised Equipment</label>
                        <textarea name="specialised_equipment" id="specialised_equipment" rows="6"
                            class="form-control @error('specialised_equipment') is-invalid @enderror">{{ old('specialised_equipment') }}</textarea>
                        @error('specialised_equipment')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- <div class="col-md-6">
                        <label class="form-label">Image</label>
                        <input type="file" name="image" id="imageInput"
                            class="form-control @error('image') is-invalid @enderror" accept="image/*">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <div class="mt-2">
                            <img id="imagePreview" src="#" alt="preview" class="img-preview d-none"
                                style="max-height:160px; object-fit:cover;">
                        </div>

                        <div class="form-text small">Allowed: jpg, png. Max size depends on server config.</div>
                    </div> --}}
                    {{-- image --}}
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

    <script src="assets/plugins/fileupload/fileupload.min.js" type="e20f7ed56361c92f3ce34ef1-text/javascript"></script>
    <script src="{{ asset('theme/admin/assets/plugins/fileupload/spartan-multi-image-picker-min.js') }}"
        type="text/javascript"></script>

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
            const form = document.getElementById('ResearchCreateForm');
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

        /* FIX: wrapper controlled size */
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
                        // Object.assign(removeBtn.style, {
                        //     position: "absolute",
                        //     top: "2px",
                        //     right: "2px",
                        //     background: "rgba(0,0,0,0.6)",
                        //     color: "#fff",
                        //     border: "none",
                        //     borderRadius: "50%",
                        //     width: "22px",
                        //     height: "22px",
                        //     cursor: "pointer"
                        // });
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
