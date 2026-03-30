@extends('backend.layouts.master')

@section('meta')
    <title>Edit Lab </title>
@endsection

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <div>
            <h6 class="fw-semibold mb-0">Lab Management</h6>
            <p class="fw-semibold mb-0">Edit Lab</p>
        </div>

        <ul class="d-flex align-items-center gap-2 mb-0">
            <li class="fw-medium">
                <a href="{{ route('backend.dashboard') }}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                </a>
            </li>
            <li>-</li>
            <li class="fw-medium">Labs</li>
        </ul>

        {{-- Button on a new line (right aligned) --}}
        <div class="text-end w-100 ">
            <a href="{{ route('lab.index') }}" class="btn btn-secondary bg-dark "><i data-feather="arrow-left"
                    class="me-2"></i>Back to
                List</a>
        </div>
    </div>
    <form action="" id="updateLabForm" method="post">
        @csrf
        @method('PUT')

        <div class="accordion-card-one accordion" id="accordionExample">
            <div class="accordion-item">
                <div class="accordion-header" id="headingOne">
                    <div class="accordion-button" data-bs-toggle="collapse" data-bs-target="#collapseOne"
                        aria-controls="collapseOne">
                        <div class="addproduct-icon">
                            <h6><i data-feather="info" class="add-info"></i><span>Basic Information</span></h6>
                            <a href="javascript:void(0);"><i data-feather="chevron-down" class="chevron-down-add"></i></a>
                        </div>
                    </div>
                </div>
                <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                    data-bs-parent="#accordionExample">
                    <div class="accordion-body">

                        <div class="row">
                            <div class="col-lg-6 col-sm-6 col-12">
                                <div class="">
                                    <label class="form-label">Name <span class="star-sign">*</span></label>
                                    <input type="text" class="form-control" id="name" name="name"
                                        value="{{ $lab->name }}">
                                </div>

                            </div>

                            <div class="col-lg-6 mt-3">
                                <div class="mb-3">
                                    <label class="form-label">Existing Images</label>
                                    <div class="d-flex flex-wrap gap-3" id="existingImagesWrap">
                                        @foreach ($lab->labImages as $image)
                                            <div class="position-relative me-2 mb-2 media-item"
                                                data-id="{{ $image->id }}">
                                                <img src="{{ image($image->image) }}" alt="lab image"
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
                            <div class="col-md-12 mb-3" id="imageUploadWrap">
                                <div class="mb-3">
                                    <label class="form-label">Upload New Image(s)</label>

                                    <!-- Drop Zone -->
                                    <div id="dropZone"
                                        class="p-4 text-center  border border-2 border-dashed rounded bg-light cursor-pointer">
                                        <i class="fa fa-cloud-upload-alt fa-2x text-primary mb-2"></i>
                                        <p class="mb-0 drop-zone">Drag & Drop images here or <span
                                                class="text-primary">click to browse</span>
                                        </p>
                                    </div>

                                    <!-- Hidden File Input -->
                                    <input type="file" id="imageInput" name="images[]" class="d-none" multiple
                                        accept="image/*">

                                    <!-- Preview -->
                                    <div id="imagePreview" class="mt-3 d-flex flex-wrap "></div>
                                </div>
                                <div class="invalid-feedback d-block images-error" style="display:none"></div>
                            </div>



                            <div class="col-md-12 mb-20">
                                <label class="form-label text-sm mb-8">Description <span
                                        class="text-danger">*</span></label>
                                <textarea name="description" class="form-control ckeditor" id="description" rows="3">{{ $lab->description }}</textarea>
                                <div class="invalid-feedback d-block name-error" style="display:none"></div>
                            </div>

                            <div class="col-md-12 mb-20">
                                <label class="form-label text-sm mb-8">Equipments <span class="text-danger">*</span></label>
                                <textarea name="equipments" class="form-control ckeditor" id="equipments" rows="3">{{ $lab->equipments }}</textarea>
                                <div class="invalid-feedback d-block name-error" style="display:none"></div>
                            </div>

                            <div class="col-md-12 mb-20">
                                <label class="form-label text-sm mb-8">Safety Protocols <span
                                        class="text-danger">*</span></label>
                                <textarea name="safety_protocols" class="form-control ckeditor" id="safety_protocols" rows="3">{{ $lab->safety_protocols }}</textarea>
                                <div class="invalid-feedback d-block name-error" style="display:none"></div>
                            </div>
                            <div class="col-md-12 mb-20">
                                <label class="form-label text-sm mb-8">Research Highlights<span
                                        class="text-danger">*</span></label>
                                <textarea name="research_highlights" class="form-control ckeditor" id="research_highlights" rows="3">{{ $lab->research_highlights }}</textarea>
                                <div class="invalid-feedback d-block name-error" style="display:none"></div>
                            </div>

                             <div class="col-md-12 mb-20">
                                <label class="form-label text-sm mb-8">Contact Info<span
                                        class="text-danger">*</span></label>
                                <textarea name="contact" class="form-control ckeditor" id="contact" rows="3">{{ $lab->contact }}</textarea>
                                <div class="invalid-feedback d-block name-error" style="display:none"></div>
                            </div>


                        </div>


                    </div>
                </div>
            </div>
        </div>




        <div class="col-lg-12 mt-3">
            <div class="btn-addproduct mb-4">
                <button type="submit" class="btn btn-primary ">Update All</button>
            </div>
        </div>
    </form>
@endsection

@section('script')
    <!-- Include CKEditor 5 -->
    <script src="https://cdn.ckeditor.com/ckeditor5/41.0.0/classic/ckeditor.js"></script>

    <style>
        .star-sign {
            color: red;
            font-weight: bold;
        }




        /* Optional Styling */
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

        #imagePreview {
            background: #f8f9fa;
        }
    </style>
    <script>
        document.querySelectorAll('.ckeditor').forEach((textarea) => {
            ClassicEditor
                .create(textarea, {
                    toolbar: [
                        'undo', 'redo', '|',
                        'heading', '|',
                        'bold', 'italic', 'underline', 'link', '|',
                        'bulletedList', 'numberedList', '|',
                        'blockQuote', 'insertTable', 'mediaEmbed'
                    ],
                    heading: {
                        options: [{
                                model: 'paragraph',
                                title: 'Paragraph',
                                class: 'ck-heading_paragraph'
                            },
                            {
                                model: 'heading1',
                                view: 'h1',
                                title: 'Heading 1',
                                class: 'ck-heading_heading1'
                            },
                            {
                                model: 'heading2',
                                view: 'h2',
                                title: 'Heading 2',
                                class: 'ck-heading_heading2'
                            }
                        ]
                    }
                })
                .catch(error => console.error(error));
        });
    </script>


    <script>
        $(document).ready(function() {

            // AJAX submission
            $('#updateLabForm').submit(function(e) {
                e.preventDefault();
                var formData = new FormData(this);

                $.ajax({
                    url: '{{ route('lab.update', $lab->id) }}',
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: response.message
                        }).then(() => {
                            window.location.href = '{{ route('lab.index') }}';
                        });
                    },
                    error: function(xhr) {
                        let errorHtml = '';
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            const errors = Object.values(xhr.responseJSON.errors).flat();
                            errorHtml = '<ul>' + errors.map(err => '<li>' + err + '</li>').join(
                                '') + '</ul>';
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorHtml = xhr.responseJSON.message;
                        } else {
                            errorHtml = 'Something went wrong!';
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            html: errorHtml
                        });
                    }
                });
            });

        });
    </script>

  <script>
    if (!window.imageUploaderInit) {
        window.imageUploaderInit = true;

        function refreshFileList(input, excludeFile) {
            const dt = new DataTransfer();
            Array.from(input.files).forEach(f => {
                if (!excludeFile || f.name !== excludeFile.name) {
                    dt.items.add(f);
                }
            });
            input.files = dt.files;
        }

        function handleFiles(files, preview, input) {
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
                        width: "25px",
                        height: "25px",
                        padding: "0px 7px",
                        cursor: "pointer"
                    });

                    removeBtn.addEventListener("click", () => {
                        wrapper.remove();
                        refreshFileList(input, file);
                    });

                    wrapper.appendChild(img);
                    wrapper.appendChild(removeBtn);
                    preview.appendChild(wrapper);
                };
                reader.readAsDataURL(file);
            });
        }

        // ---------------------------------------------------------
        // EVENT DELEGATION — WORKS EVEN IF MODAL HTML RELOADS
        // ---------------------------------------------------------

        // Click on dropzone → open input
        document.addEventListener("click", e => {
            if (e.target.closest("#dropZone")) {
                const input = document.querySelector("#imageInput");
                if (input) input.click();
            }
        });

        // File input change
        document.addEventListener("change", e => {
            if (e.target.id === "imageInput") {
                const input = e.target;
                const preview = document.getElementById("imagePreview");
                handleFiles(input.files, preview, input);
            }
        });

        // Drag over
        document.addEventListener("dragover", e => {
            const dz = e.target.closest("#dropZone");
            if (dz) {
                e.preventDefault();
                dz.classList.add("dragover");
            }
        });

        // Drag leave
        document.addEventListener("dragleave", e => {
            const dz = e.target.closest("#dropZone");
            if (dz) {
                dz.classList.remove("dragover");
            }
        });

        // Drop files
        document.addEventListener("drop", e => {
            const dz = e.target.closest("#dropZone");
            if (dz) {
                e.preventDefault();
                dz.classList.remove("dragover");

                const input = document.querySelector("#imageInput");
                const preview = document.getElementById("imagePreview");

                handleFiles(e.dataTransfer.files, preview, input);

                // Update input file list
                const dt = new DataTransfer();
                Array.from(input.files).forEach(f => dt.items.add(f));
                Array.from(e.dataTransfer.files).forEach(f => dt.items.add(f));
                input.files = dt.files;
            }
        });

        // Existing media delete (edit mode)
        document.addEventListener("click", function(e) {
            if (e.target.classList.contains("delete-media")) {
                const wrapper = e.target.closest(".media-item");
                const imageId = wrapper.getAttribute("data-id");

                let hidden = document.createElement("input");
                hidden.type = "hidden";
                hidden.name = "removed_images[]";
                hidden.value = imageId;

                document.querySelector("#updateLabForm").appendChild(hidden);
                wrapper.remove();
            }
        });

    }
</script>
@endsection
