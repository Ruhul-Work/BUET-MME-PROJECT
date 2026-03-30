@extends('backend.layouts.master')

@section('meta')
    <title>Edit Service Gallery</title>
@endsection

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <div>
            <h6 class="fw-semibold mb-0">Edit Service Gallery</h6>
            <p class="text-muted m-0">Update Service Gallery</p>
        </div>
        <div>
            <a href="{{ route('serviceGallery.index') }}" class="btn btn-sm btn-outline-secondary">
                <iconify-icon icon="ic:baseline-keyboard-backspace" class="me-1"></iconify-icon> Back to list
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header py-16 px-24 border-0">
            <h5 class="card-title mb-0">Service Gallery Edit Form</h5>
        </div>

        <div class="card-body p-24">
            <form id="serviceGalleryEditForm" action="{{ route('serviceGallery.update', $servicegallery->id) }}" method="post"
                enctype="multipart/form-data" novalidate>
                @csrf
                @method('PUT')

                <div class="row">
                    {{-- Title --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title"
                            class="form-control radius-8 @error('title') is-invalid @enderror"
                            placeholder="e.g. Industrial Metallurgy" value="{{ old('title', $servicegallery->title) }}">
                        <div class="invalid-feedback d-block title-error"
                            style="{{ $errors->has('title') ? '' : 'display:none' }}">
                            {{ $errors->first('title') }}
                        </div>
                    </div>

                    <!-- Existing event Images -->
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label class="form-label">Existing Servive Gallery Images</label>
                            <div class="d-flex flex-wrap" id="existingImagesWrap">
                                @foreach ($servicegallery->images as $image)
                                    <div class="position-relative me-2 mb-2 media-item" data-id="{{ $image->id }}">
                                        <img src="{{ asset($image->image_url) }}" alt="service gallery image"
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


                    {{-- Description --}}
                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" id="description" rows="6"
                            class="form-control @error('description') is-invalid @enderror" placeholder="Full description...">{{ old('description', strip_tags($servicegallery->description)) }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-12 d-flex gap-2 mt-3">
                    <a href="{{ route('serviceGallery.index') }}"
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
            const form = document.querySelector('#serviceGalleryEditForm');
            if (!form) return console.error('Form with id="serviceGalleryEditForm" not found.');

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
        fetch('/servicegallery/' + id, {
            method: 'POST', // or PUT
            body: new FormData(form)
        }).then(r => r.json()).then(data => {
            if (data.success) {

                // Clear newly added previews
                filesArray = [];
                rebuildFileInput();
                renderNewPreviews();

                // Re-render existing images from response.event.images:
                let html = '';
                data.servicegallery.images.forEach(img => {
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
