@extends('backend.layouts.master')

@section('meta')
    <title>Edit Notice</title>
@endsection

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <div>
            <h6 class="fw-semibold mb-0">Notice Management</h6>
            <p class="fw-semibold mb-0">Edit Notice</p>
        </div>

        <ul class="d-flex align-items-center gap-2 mb-0">
            <li class="fw-medium">
                <a href="{{ route('backend.dashboard') }}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                </a>
            </li>
            <li>-</li>
            <li class="fw-medium">Notice</li>
        </ul>

        {{-- Button on a new line (right aligned) --}}
        <div class="text-end w-100 ">
            <a href="{{ route('notice.index') }}" class="btn btn-secondary bg-dark "><i data-feather="arrow-left"
                    class="me-2"></i>Back to
                Notices</a>
        </div>
    </div>
    <form action="" id="editNotice" method="post">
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
                            <div class="col-lg-5 col-sm-6 col-12">
                                <div class="">
                                    <label class="form-label">Title <span class="star-sign">*</span></label>
                                    <input type="text" class="form-control" id="name" name="title" value="{{ $notice->title }}">
                                </div>

                            </div>

                            <div class="col-md-4 ">
                                <label class="form-label text-sm mb-8">Type <span class="text-danger">*</span></label>
                                <select name="notice_type" id="notice_type" class="form-control " required>
                                    <option value="normal" {{$notice->type==='normal'?'selected':''}}>Normal</option>
                                    <option value="important"  {{$notice->type==='important'?'selected':''}}>Important</option>
                                    <option value="urgent"  {{$notice->type==='urgent'?'selected':''}}>Urgent</option>

                                </select>
                            </div>

                            <div class="col-md-3 ">
                                <label class="form-label text-sm mb-8">Category <span class="text-danger">*</span></label>
                                <select name="notice_category_id" id="notice_category" class="form-control js-s2-ajax"
                                    data-url="{{ route('noticeCategory.select2') }}"
                                    data-placeholder="Select Notice Category">
                                    <option value="{{ $notice->notice_category_id }}" selected>{{ $notice->noticeCategory->name }}</option>
                                </select>
                            </div>


                            <div class="col-md-5 mb-20">
                                <label class="form-label text-sm mb-8">Notice File </label>
                                <input type="file" name="notice_file" class="form-control radius-8 p-1" >
                                <div class="invalid-feedback d-block name-error" style="display:none"></div>
                            </div>

                            <div class="col-md-3 mb-20">
                                <label class="form-label text-sm mb-8">Notice Date <span
                                        class="text-danger">*</span></label>
                                <input type="date" name="notice_date" class="form-control radius-8" required value="{{ $notice->notice_date }}">
                                <div class="invalid-feedback d-block name-error" style="display:none"></div>
                            </div>

                            <div class="col-md-12 mb-20">
                                <label class="form-label text-sm mb-8">Description <span
                                        class="text-danger">*</span></label>
                                <textarea name="description" class="form-control" id="description" rows="3">{{$notice->description}}</textarea>
                                <div class="invalid-feedback d-block name-error" style="display:none"></div>
                            </div>


                        </div>


                    </div>
                </div>
            </div>
        </div>

       
        

        <div class="col-lg-12 mt-3">
            <div class="btn-addproduct mb-4">
                <button type="submit" class="btn btn-primary ">Save All</button>
            </div>
        </div>
    </form>
@endsection
@section('script')
    <style>
        .star-sign {
            color: red;
            font-weight: bold;
        }
    </style>
    <script src="{{ asset('theme/admin/assets/plugins/fileupload/spartan-multi-image-picker-min.js') }}"
        type="text/javascript"></script>
    <script>
        $(document).ready(function() {

            $('#editNotice').submit(function(e) {
                e.preventDefault(); // Prevent the form from submitting normally
                var formData = new FormData(this);

                // Make AJAX request
                $.ajax({
                    url: '{{ route('notice.update', $notice->id) }}',
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: response.message,
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href =
                                    '{{ route('notice.index') }}';
                            }
                        });
                    },
                    error: function(xhr, status, error) {
                        // Parse the JSON response from the server
                        try {
                            var responseObj = JSON.parse(xhr.responseText);
                            var errorMessages = responseObj.errors ? Object.values(responseObj
                                .errors).flat() : [responseObj.message];
                            var errorMessageHTML = '<ul>' + errorMessages.map(errorMessage =>
                                '<li>' + errorMessage + '</li>').join('') + '</ul>';

                            // Show error messages using SweetAlert
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                html: errorMessageHTML,
                            });
                        } catch (e) {
                            console.error('Error parsing JSON response:', e);
                            // Show default error message using SweetAlert
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: 'An error occurred while processing your request. Please try again later.',
                            });
                        }
                    }

                });
            });

        });
        window.S2.auto()
    </script>
    <script>
        ClassicEditor
            .create(document.querySelector('#description'), {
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
@endsection
