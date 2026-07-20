@extends('backend.layouts.master')

@section('meta')
    <title>Create Gallery</title>
@endsection

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <div>
            <h6 class="fw-semibold mb-0">Add Gallery</h6>
            <p class="text-muted m-0">Create new Gallery</p>
        </div>
         <div>
            <a href="{{ route('gallery.index') }}" class="btn btn-sm btn-outline-primary"
                style="height:32px; display:flex; align-items:center;">
                <iconify-icon icon="ic:baseline-keyboard-backspace" class="me-1" width="18"></iconify-icon>
                Back to list
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header py-16 px-24 border-0">
            <h5 class="card-title mb-0">Gallery Form</h5>
        </div>

        <div class="card-body p-24">
            <form id="galleryCreateForm" action="{{ route('gallery.store') }}" method="post" enctype="multipart/form-data"
                novalidate>
                @csrf

                <div class="row">
                    {{-- Title --}}
                    <div class="col-md-6 mb-20">
                        <label class="form-label text-sm mb-8">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title"
                            class="form-control radius-8 @error('title') is-invalid @enderror" placeholder="e.g. abc"
                            value="{{ old('title') }}">
                        <div class="invalid-feedback d-block natitlemtitlee-error"
                            style="{{ $errors->has('title') ? '' : 'display:none' }}">
                            {{ $errors->first('title') }}
                        </div>
                    </div>

                    {{-- Image --}}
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


                    {{-- Video_url --}}

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Video URL <span class="text-danger">*</span></label>

                        <div class="input-group">
                            <span class="input-group-text">
                                <iconify-icon icon="mdi:video-outline" class="text-lg"></iconify-icon>
                            </span>

                            <input type="url" name="video_url" id="video_url" class="form-control radius-8"
                                placeholder="https://youtu.be/example or any video URL">

                            <button type="button" class="btn btn-primary" id="preview-video-btn">
                                Preview
                            </button>
                        </div>

                        <!-- Video Preview -->
                        <div id="video-preview-container" class="mt-3 d-none">
                            <label class="form-label fw-bold">Preview:</label>
                            <div class="ratio ratio-16x9 border rounded">
                                <iframe id="video-preview" src="" allowfullscreen></iframe>
                            </div>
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
                    <a href="{{ route('gallery.index') }}"
                        class="btn border border-danger-600 text-danger-600 px-40 py-11 radius-8">Cancel</a>
                    <button type="submit" class="btn btn-primary px-48 py-12 radius-8" id="submitBtn">Save</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('theme/admin/assets/plugins/fileupload/spartan-multi-image-picker-min.js') }}"
        type="text/javascript"></script>
    <!-- Include CKEditor 5 Classic build from CDN -->
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <script src="assets/plugins/fileupload/fileupload.min.js" type="e20f7ed56361c92f3ce34ef1-text/javascript"></script>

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
            const form = document.getElementById('galleryCreateForm');
            const submitBtn = document.getElementById('submitBtn');
            if (form && submitBtn) {
                form.addEventListener('submit', function() {
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Saving...';
                });
            }
        })();
    </script>

    {{-- video_url script --}}
    <script>
        document.getElementById("preview-video-btn").addEventListener("click", function() {
            let url = document.getElementById("video_url").value.trim();
            let previewContainer = document.getElementById("video-preview-container");
            let iframe = document.getElementById("video-preview");

            if (!url) {
                alert("Please enter a video URL.");
                return;
            }

            // Convert YouTube link -> embed format
            if (url.includes("youtube.com") || url.includes("youtu.be")) {
                let videoId = url.split("v=")[1] || url.split("/").pop();
                videoId = videoId.split("&")[0];

                iframe.src = "https://www.youtube.com/embed/" + videoId;
            } else {
                // Assume direct video link
                iframe.src = url;
            }

            previewContainer.classList.remove("d-none");
        });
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
                            top: "2px",
                            right: "2px",
                            background: "rgba(0,0,0,0.6)",
                            color: "#fff",
                            border: "none",
                            borderRadius: "50%",
                            width: "22px",
                            height: "22px",
                            cursor: "pointer"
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
