@extends('backend.layouts.master')

@section('meta')
    <title>Edit Research</title>
@endsection

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <div>
            <h6 class="fw-semibold mb-0">Edit Research</h6>
            <p class="text-muted m-0">Update research / project entry</p>
        </div>
        <div>
            <a href="{{ route('defense.research.index') }}" class="btn btn-sm btn-outline-secondary">
                <iconify-icon icon="ic:baseline-keyboard-backspace" class="me-1"></iconify-icon> Back to list
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Research Edit Form</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('defense.research.update', $research->id) }}" method="POST"
                enctype="multipart/form-data" id="ResearchEditForm">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title', $research->title) }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Slug</label>
                        <input type="slug" name="slug"
                            class="form-control radius-8 @error('slug') is-invalid @enderror"
                            value="{{ old('slug', $research->slug) }}">
                        <div class="invalid-feedback d-block slug-error"
                            style="{{ $errors->has('slug') ? '' : 'display:none' }}">
                            {{ $errors->first('slug') }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Current Works</label>
                        <textarea name="current_works" id="current_works" rows="4"
                            class="form-control @error('current_works') is-invalid @enderror" placeholder="Describe current works...">{{ old('current_works', $research->current_works) }}</textarea>
                        @error('current_works')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Research Group</label>
                        <input type="text" name="research_group"
                            class="form-control @error('research_group') is-invalid @enderror"
                            value="{{ old('research_group', $research->research_group) }}"
                            placeholder="e.g. NanoMaterials Lab">
                        @error('research_group')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Future Works</label>
                        <textarea name="future_works" id="future_works" rows="4"
                            class="form-control @error('future_works') is-invalid @enderror" placeholder="Planned / future works...">{{ old('future_works', $research->future_works) }}</textarea>
                        @error('future_works')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Specialised Equipment</label>
                        <textarea name="specialised_equipment" id="specialised_equipment" rows="6"
                            class="form-control @error('specialised_equipment') is-invalid @enderror">{{ old('specialised_equipment', $research->specialised_equipment) }}</textarea>
                        @error('specialised_equipment')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>


                    {{-- image --}}
                    <!-- Existing research/project Images -->
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label class="form-label">Existing Research Images</label>
                            <div class="d-flex flex-wrap" id="existingImagesWrap">
                                @foreach ($research->images as $image)
                                    <div class="position-relative me-2 mb-2 media-item" data-id="{{ $image->id }}">
                                        <img src="{{ asset($image->image_url) }}" alt="research image"
                                            style="width:100px;height:100px;object-fit:cover;border-radius:4px;">
                                        <button type="button" class="btn btn-sm btn-danger delete-media"
                                            style="position:absolute;top:2px;right:2px;border-radius:50%;padding:0 6px;">&times;
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Upload New Images -->
                    <div class="col-md-6 mb-3" id="imageUploadWrap">
                        <div class="mb-3">
                            <label class="form-label">Upload New Image(s)</label>

                            <!-- Drop Zone -->
                            <div id="dropZone"
                                class="p-4 text-center border border-2 border-dashed rounded bg-light cursor-pointer">
                                <i class="fa fa-cloud-upload-alt fa-2x text-primary mb-2"></i>
                                <p class="mb-0">Drag & Drop images here or <span class="text-primary">click to
                                        browse</span></p>
                            </div>

                            <!-- Hidden File Input -->
                            <input type="file" id="imageInput" name="image[]" class="d-none" multiple accept="image/*">

                            <!-- Preview -->
                            <div id="imagePreview" class="mt-3 d-flex flex-wrap"></div>
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" id="description" rows="6"
                            class="form-control @error('description') is-invalid @enderror" placeholder="Full description...">{{ old('description', $research->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 d-flex gap-2 mt-3">
                        <a href="{{ route('defense.research.index') }}"
                            class="btn border border-danger-600 text-danger-600 px-40 py-11 radius-8">Cancel</a>
                        <button type="submit" class="btn btn-primary px-48 py-12 radius-8"
                            id="submitBtn">Update</button>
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
            const editorFields = ['description', 'current_works', 'future_works', 'specialised_equipment'];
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
            const form = document.getElementById('ResearchEditForm');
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


    {{-- image --}}
    <style>
        .star-sign {
            color: red;
            font-weight: bold;
        }

        /* #imagePreview .preview-item {
                        position: relative;
                        display: inline-block;
                        margin: 5px;
                    } */

        #imagePreview .preview-item {
            position: relative;
            display: inline-flex;
            width: 100px;
            height: 100px;
            margin: 6px;
            border-radius: 8px;
        }

        #imagePreview img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        #imagePreview .remove-new {
            position: absolute;
            top: 6px;
            right: 6px;
            background: rgba(0, 0, 0, 0.75);
            color: #fff;
            border: none;
            border-radius: 50%;
            width: 24px;
            height: 26px;

            display: flex;
            align-items: center;
            justify-content: center;

            cursor: pointer;
            font-size: 16px;
            line-height: 0;

            z-index: 2;
            transition: 0.2s;
        }

        #imagePreview .remove-new:hover {
            background: rgba(220, 0, 0, 0.85);
        }
    </style>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const form = document.querySelector('#ResearchEditForm');
            if (!form) return console.error('Form with id="ResearchEditForm" not found.');

            const dropZone = document.getElementById("dropZone");
            const imageInput = document.getElementById("imageInput");
            const imagePreview = document.getElementById("imagePreview");
            const existingImagesWrap = document.getElementById("existingImagesWrap");

            // Container for removed existing image ids (will append hidden inputs here)
            const removedInputs = document.createElement('div');
            removedInputs.id = "removedImagesContainer";
            form.appendChild(removedInputs);

            // Manage newly added files with an array (safer than relying on file.name)
            let filesArray = [];

            // --- Existing images delete (existing images already stored in DB) ---
            existingImagesWrap.addEventListener("click", function(e) {
                if (e.target.classList.contains("delete-media")) {
                    const wrapper = e.target.closest(".media-item");
                    const id = wrapper.getAttribute("data-id");

                    // Create hidden input to notify backend
                    let input = document.createElement("input");
                    input.type = "hidden";
                    input.name = "removed_images[]";
                    input.value = id;
                    removedInputs.appendChild(input);

                    // Remove from UI
                    wrapper.remove();
                }
            });

            // --- Helpers for previews of new files ---
            function renderNewPreviews() {
                imagePreview.innerHTML = '';
                filesArray.forEach((fileObj, index) => {
                    const wrapper = document.createElement("div");
                    wrapper.classList.add("preview-item", "me-2", "mb-2");
                    wrapper.style.position = "relative";

                    const img = document.createElement("img");
                    img.style.width = "100px";
                    img.style.height = "100px";
                    img.style.objectFit = "cover";
                    img.style.borderRadius = "4px";

                    const reader = new FileReader();
                    reader.onload = (e) => {
                        img.src = e.target.result;
                    };
                    reader.readAsDataURL(fileObj.file);

                    const removeBtn = document.createElement("button");
                    removeBtn.type = "button";
                    removeBtn.innerHTML = "&times;";
                    removeBtn.classList.add("remove-new", "btn", "btn-sm");
                    removeBtn.style.position = "absolute";
                    removeBtn.style.top = "4px";
                    removeBtn.style.right = "4px";
                    removeBtn.addEventListener("click", () => {
                        filesArray.splice(index, 1);
                        rebuildFileInput();
                        renderNewPreviews();
                    });

                    wrapper.appendChild(img);
                    wrapper.appendChild(removeBtn);
                    imagePreview.appendChild(wrapper);
                });
            }

            function rebuildFileInput() {
                const dt = new DataTransfer();
                filesArray.forEach(fObj => dt.items.add(fObj.file));
                imageInput.files = dt.files;
            }

            // Accept files and add to filesArray
            function handleFiles(fileList) {
                Array.from(fileList).forEach(file => {
                    if (!file.type.startsWith("image/")) return;
                    filesArray.push({
                        file
                    });
                });
                rebuildFileInput();
                renderNewPreviews();
            }

            // Dropzone / click / drag handlers
            dropZone.addEventListener("click", () => imageInput.click());

            imageInput.addEventListener("change", () => handleFiles(imageInput.files));

            dropZone.addEventListener("dragover", e => {
                e.preventDefault();
                dropZone.classList.add("dragover");
            });
            dropZone.addEventListener("dragleave", () => dropZone.classList.remove("dragover"));

            dropZone.addEventListener("drop", e => {
                e.preventDefault();
                dropZone.classList.remove("dragover");
                const droppedFiles = e.dataTransfer.files;
                handleFiles(droppedFiles);
            });

            function refreshExistingImagesHtml(htmlString) {
                existingImagesWrap.innerHTML = htmlString;
            }

        });
    </script>

    <script>
        fetch('/research/' + id, {
            method: 'POST', // or PUT
            body: new FormData(form)
        }).then(r => r.json()).then(data => {
            if (data.success) {

                // Clear newly added previews
                filesArray = [];
                rebuildFileInput();
                renderNewPreviews();

                // Re-render existing images from response.research.images:
                let html = '';
                data.research.images.forEach(img => {
                    html += `<div class="position-relative me-2 mb-2 media-item" data-id="${img.id}">
                <img src="${img.image_url}" style="width:100px;height:100px;object-fit:cover;border-radius:4px;">
                <button type="button" class="btn btn-sm btn-danger delete-media" style="position:absolute;top:2px;right:2px;border-radius:50%;padding:0 6px;">&times;</button>
              </div>`;
                });
                existingImagesWrap.innerHTML = html;
            } else {
                alert('Update failed');
            }
        });
    </script>


@endsection
