<div class="modal-header py-16 px-24 border-0" data-modal-key="banner-create">
    <h5 class="modal-title">Add Banner</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>

<div class="modal-body p-24">
    <form id="bannerCreateForm" action="{{ route('banner.store') }}" method="post" data-ajax="true" enctype="multipart/form-data">
        @csrf
        <div class="row">

            <div class="col-md-12 mb-20">
                <label class="form-label text-sm mb-8">Title <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control radius-8"
                    placeholder="e.g. Undergraduate Admission" >
                <div class="invalid-feedback d-block name-error" style="display:none"></div>
            </div>
            
            <!-- Upload New Images -->
            <div class="col-md-12 mb-3" id="imageUploadWrap">
                <div class="mb-3">
                    <label class="form-label">Upload Image<span class="text-danger">*</span></label>

                    <!-- Drop Zone -->
                    <div id="dropZone"
                        class="p-4 text-center  border border-2 border-dashed rounded bg-light cursor-pointer">
                        <i class="fa fa-cloud-upload-alt fa-2x text-primary mb-2"></i>
                        <p class="mb-0 drop-zone">Drag & Drop images here or <span class="text-primary">click to browse</span>
                        </p>
                    </div>

                    <!-- Hidden File Input -->
                    <input type="file" id="imageInput" name="image" class="d-none"  accept="image/*">
                    
                    <!-- Preview -->
                    <div id="imagePreview" class="mt-3 d-flex flex-wrap "></div>
                </div>
                 <div class="invalid-feedback d-block images-error" style="display:none"></div>
            </div>

             <div class="col-md-12 mb-20">
                <label class="form-label text-sm mb-8">Sub Title<span class="text-danger">*</span></label>
                <textarea name="sub_title" class="form-control" id="sub_title" rows="3"></textarea>
                <div class="invalid-feedback d-block sub_title-error" style="display:none"></div>
            </div>

            <div class="d-flex align-items-center justify-content-center gap-3 mt-16">
                <button type="button" class="btn border border-danger-600 text-danger-600 px-40 py-11 radius-8"
                    data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary px-48 py-12 radius-8">Save</button>
            </div>
    </form>
</div>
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

    #imagePreview img{
        max-width: 120px;
        max-height: 120px;
        margin: 5px;
        border: 1px solid #ddd;
        border-radius: 6px;
       
    }
     #imagePreview{
        background: #f8f9fa;
     }
</style>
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
}
</script>
<script>
        ClassicEditor
            .create(document.querySelector('#sub_title'), {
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
            .catch(error => {
                console.error(error);
            });
    </script>

