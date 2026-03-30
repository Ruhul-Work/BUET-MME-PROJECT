@extends('backend.layouts.master')

@section('meta')
    <title>Website Settings </title>
@endsection

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <div>
            <h6 class="fw-semibold mb-0">Website Management</h6>
            <p class="fw-semibold mb-0"></p>
        </div>

        <ul class="d-flex align-items-center gap-2 mb-0">
            <li class="fw-medium">
                <a href="" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                </a>
            </li>
            <li>-</li>
            <li class="fw-medium">Company Settings</li>
        </ul>

        {{-- Button on a new line (right aligned) --}}
        {{-- <div class="text-end w-100 ">
            <a href="" class="btn btn-secondary bg-dark "><i data-feather="arrow-left" class="me-2"></i>Back
                </a>
        </div> --}}
    </div>

    <form action="" id="createSubcategory" method="post" enctype="multipart/form-data">
        @csrf

        <div class="card ">
            <div class="card-body  ">
                <div class="accordion-card-one accordion mb-6" id="accordionExample">
                    <div class="accordion-item">
                        <div class="accordion-header" id="headingOne">
                            <div class="accordion-button" data-bs-toggle="collapse" data-bs-target="#collapseOne"
                                aria-controls="collapseOne">
                                <div class="addproduct-icon">
                                    <h6><i data-feather="info" class="add-info"></i><span>Basic Information</span></h6>
                                    <a href="javascript:void(0);"><i data-feather="chevron-down"
                                            class="chevron-down-add"></i></a>
                                </div>
                            </div>
                        </div>
                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body">

                                <div class="row">


                                    <div class="col-lg-3 col-sm-6 col-12">
                                        <div class="mb-3 add-product">
                                            <label class="form-label">Company Name <span class="star-sign">*</span></label>
                                            <input type="text" class="form-control" name="company_name"
                                                value="{{ $company_name ?? '' }}">

                                        </div>

                                    </div>
                                    <div class="col-lg-3 col-sm-6 col-12">
                                        <div class="mb-3 add-product">
                                            <label class="form-label">Company Title<span class="star-sign">*</span></label>
                                            <input type="text" class="form-control" name="title"
                                                value="{{ $title ?? '' }}">
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-sm-6 col-12">
                                        <div class="mb-3 add-product">
                                            <label class="form-label">Company Email<span class="star-sign">*</span></label>
                                            <input type="email" class="form-control" name="email"
                                                value="{{ $email ?? '' }}">
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-sm-6 col-12">
                                        <div class="mb-3 add-product">
                                            <label class="form-label">Phone<span class="star-sign">*</span></label>
                                            <input type="text" class="form-control" name="phone"
                                                value="{{ $phone ?? '' }}">
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-sm-6 col-12">
                                        <div class="mb-3 add-product">
                                            <label class="form-label">Website<span class="star-sign">*</span></label>
                                            <input type="text" class="form-control" name="website"
                                                value="{{ $website ?? '' }}">
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-sm-6 col-12">
                                        <div class="mb-3 add-product">
                                            <label class="form-label">Address<span class="star-sign">*</span></label>
                                            <input type="text" class="form-control" name="address"
                                                value="{{ $address ?? '' }}">
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-sm-6 col-12">
                                        <div class="mb-3 add-product">
                                            <label class="form-label">Country<span class="star-sign">*</span></label>
                                            <input type="text" class="form-control" name="country"
                                                value="{{ $country ?? '' }}">
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-sm-6 col-12">
                                        <div class="mb-3 add-product">
                                            <label class="form-label">State<span class="star-sign">*</span></label>
                                            <input type="text" class="form-control" name="state"
                                                value="{{ $state ?? '' }}">
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-sm-6 col-12">
                                        <div class="mb-3 add-product">
                                            <label class="form-label">City<span class="star-sign">*</span></label>
                                            <input type="text" class="form-control" name="city"
                                                value="{{ $city ?? '' }}">
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-sm-6 col-12">
                                        <div class="mb-3 add-product">
                                            <label class="form-label">Postal Code<span class="star-sign">*</span></label>
                                            <input type="text" class="form-control" name="postal_code"
                                                value="{{ $postal_code ?? '' }}">
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-sm-6 col-12">
                                        <div class="mb-3 add-product">
                                            <label class="form-label">Undergraduate Seat<span
                                                    class="star-sign">*</span></label>
                                            <input type="text" class="form-control" name="undergraduate_seat"
                                                value="{{ $undergraduate_seat ?? '' }}">
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-sm-6 col-12">
                                        <div class="mb-3 add-product">
                                            <label class="form-label">Major Material<span
                                                    class="star-sign">*</span></label>
                                            <input type="text" class="form-control" name="major_material"
                                                value="{{ $major_material ?? '' }}">
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-sm-6 col-12">
                                        <div class="mb-3 add-product">
                                            <label class="form-label">Active Research Lab<span
                                                    class="star-sign">*</span></label>
                                            <input type="text" class="form-control" name="research_lab"
                                                value="{{ $active_research_lab ?? '' }}">
                                        </div>
                                    </div>


                                </div>
                                <div class="row">

                                    <div class="col-lg-3 col-sm-6 col-12">
                                        <div class="mb-3 add-product">
                                            <label class="form-label">Description</label>
                                            <textarea type="text" class="form-control" rows="7" name="description">{{ $description }} </textarea>
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-sm-6 col-12">
                                        <div class="mb-3 add-product">
                                            <label class="form-label">Nav Icon<span class="star-sign">*</span></label>

                                            <div class="form-group">
                                                <div class="row" id="icon">

                                                </div>
                                                <div> <img src="{{ image($icon) }}" alt=""></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-sm-6 col-12">
                                        <div class="mb-3 add-product">
                                            <label class="form-label">Company Logo<span class="star-sign">*</span></label>

                                            <div class="form-group">
                                                <div class="row" id="logo">

                                                </div>
                                                <div> <img src="{{ image($logo) }}" alt=""></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-sm-6 col-12">
                                        <div class="mb-3 add-product">
                                            <label class="form-label">White Logo</label>

                                            <div class="form-group">
                                                <div class="row" id="meta_image">

                                                </div>
                                                <div> <img src="{{ image($meta_image) }}" alt=""></div>
                                            </div>
                                        </div>
                                    </div>

                                    {{--
                                    <div class="row">
                                        <div class="col-12 mb-8">
                                            <label class="form-label text-sm mb-8">Active?</label>
                                            <div class="form-switch switch-purple d-flex align-items-center gap-3">
                                                <input type="hidden" name="is_active" value="0">
                                                <input class="form-check-input" type="checkbox" name="is_active"
                                                    value="1" id="categoryIsActive" checked>
                                                <label class="form-check-label" for="categoryIsActive">Enable this
                                                    Brand</label>
                                            </div>
                                            <div class="invalid-feedback d-block is_active-error" style="display:none">
                                            </div>
                                        </div>
                                    </div> --}}


                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="accordion-card-one accordion " id="accordionExample2">
                    <div class="accordion-item ">
                        <div class="accordion-header" id="headingTwo">
                            <div class="accordion-button" data-bs-toggle="collapse" data-bs-target="#collapseTwo"
                                aria-controls="collapseTwo">
                                <div class="text-editor add-list">
                                    <div class="addproduct-icon list icon">
                                        <h6><i data-feather="life-buoy" class="add-info"></i><span>Social Links</span>
                                        </h6>
                                        <a href="javascript:void(0);"><i data-feather="chevron-down"
                                                class="chevron-down-add"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="collapseTwo" class="accordion-collapse collapse show" aria-labelledby="headingTwo"
                            data-bs-parent="#accordionExample2">
                            <div class="accordion-body">

                                <div class="tab-content" id="pills-tabContent">
                                    <div class="tab-pane fade show active" id="pills-home" role="tabpanel"
                                        aria-labelledby="pills-home-tab">
                                        <div class="row">


                                            <div class="col-lg-4 col-sm-6 col-12">
                                                <div class=" add-product">
                                                    <label class="form-label">Facebook</label>
                                                    <input type="text" class="form-control" name="facebook"
                                                        value="{{ $facebook ?? '' }}">
                                                </div>
                                            </div>

                                            <div class="col-lg-4 col-sm-6 col-12 ">
                                                <div class=" add-product">
                                                    <label class="form-label">Twitter</label>
                                                    <input type="text" class="form-control" name="twitter"
                                                        value="{{ $twitter ?? '' }}">
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-sm-6 col-12 ">
                                                <div class=" add-product">
                                                    <label class="form-label">Instagram</label>
                                                    <input type="text" class="form-control" name="instagram"
                                                        value="{{ $instagram ?? '' }}">
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-sm-6 col-12 ">
                                                <div class=" add-product">
                                                    <label class="form-label">Linked In</label>
                                                    <input type="text" class="form-control" name="linkedin"
                                                        value="{{ $linkedin ?? '' }}">
                                                </div>
                                            </div>




                                        </div>
                                        {{-- <div class="row mt-2">

                                            <div class="col-lg-5 col-sm-6 col-12 ">
                                                <div class="add-product list ">
                                                    <label class="form-label "> Meta Description</label>
                                                    <textarea rows="8" cols="5" class="form-control h-100" name="meta_description"
                                                        placeholder="Enter text here">{{ old('meta_description') }}</textarea>

                                                </div>
                                            </div>
                                        </div> --}}
                                    </div>


                                </div>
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


<link rel="stylesheet" href="{{ asset('theme/admin/assets/css/image-uploader.min.css') }}">
<script src="{{ asset('theme/admin/assets/plugins/fileupload/image-uploader.min.js') }}" type="text/javascript">
</script>
<script src="{{ asset('theme/admin/assets/plugins/fileupload/spartan-multi-image-picker-min.js') }}"
    type="text/javascript"></script>

    <script>
        $(document).ready(function() {

            function generateSlug(name) {

                var pattern = /[a-zA-Z0-9\u0980-\u09FF]+/g;

                return name.toLowerCase().match(pattern).join('_');
            }

            // Event listener for name field
            $('#name').on('input', function() {
                var name = $(this).val();
                var slug = name ? generateSlug(name) : null; // Generate slug only if name is not empty
                $('#slug').val(slug);
            });

            $('#createSubcategory').submit(function(e) {
                e.preventDefault(); // Prevent the form from submitting normally
                var formData = new FormData(this);

                // Make AJAX request
                $.ajax({
                    url: '{{ route('settings.store') }}',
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
                                    '';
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




            $("#icon").spartanMultiImagePicker({
                fieldName: 'icon',
                maxCount: 1,
                rowHeight: '200px',
                groupClassName: 'col',
                maxFileSize: '',
                dropFileLabel: "Drop Here",
                onExtensionErr: function(index, file) {
                    console.log(index, file, 'extension err');
                    alert('Please only input png or jpg type file')
                },
                onSizeErr: function(index, file) {
                    console.log(index, file, 'file size too big');
                    alert('File size too big max:250KB');
                }
            });
            $("#logo").spartanMultiImagePicker({
                fieldName: 'logo',
                maxCount: 1,
                rowHeight: '200px',
                groupClassName: 'col',
                maxFileSize: '',
                dropFileLabel: "Drop Here",
                onExtensionErr: function(index, file) {
                    console.log(index, file, 'extension err');
                    alert('Please only input png or jpg type file')
                },
                onSizeErr: function(index, file) {
                    console.log(index, file, 'file size too big');
                    alert('File size too big max:250KB');
                }
            });

            $("#meta_image").spartanMultiImagePicker({
                fieldName: 'meta_image',
                maxCount: 1,
                rowHeight: '200px',
                groupClassName: 'col',
                maxFileSize: '',
                dropFileLabel: "Drop Here",
                onExtensionErr: function(index, file) {
                    console.log(index, file, 'extension err');
                    alert('Please only input png or jpg type file')
                },
                onSizeErr: function(index, file) {
                    console.log(index, file, 'file size too big');
                    alert('File size too big max:250KB');
                }
            });



        });
    </script>
@endsection
