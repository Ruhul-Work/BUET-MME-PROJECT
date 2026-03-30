<div class="modal-header py-16 px-24 border-0" data-modal-key="faculty-create">
    <h5 class="modal-title">Add Faculty</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>

<div class="modal-body p-24">
    <form id="facultyCreateForm" action="{{ route('faculty.store') }}" method="post" data-ajax="true" enctype="multipart/form-data">
        @csrf
        <div class="row">
            {{-- name --}}
            <div class="col-md-6 mb-20">
                <label class="form-label text-sm mb-8">Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control radius-8" placeholder="e.g. xyz">
                <div class="invalid-feedback d-block name-error" style="display:none"></div>
            </div>
            {{-- email --}}
            <div class="col-md-6 mb-20">
                <label class="form-label text-sm mb-8">Email</label>
                <input type="email" name="email" class="form-control radius-8" placeholder="faculty@example.com">
                <div class="invalid-feedback d-block email-error" style="display:none"></div>
            </div>
            {{-- phone --}}
            <div class="col-md-6 mb-20">
                <label class="form-label text-sm mb-8">Phone</label>
                <input type="text" name="phone" class="form-control radius-8" placeholder="+8801XXXXXXXXX">
                <div class="invalid-feedback d-block phone-error" style="display:none"></div>
            </div>
            {{-- Education --}}
            <div class="col-md-6 mb-20">
                <label class="form-label text-sm mb-8">Education <span class="text-danger">*</span></label>
                <input type="text" name="education" class="form-control radius-8">
                <div class="invalid-feedback d-block education-error" style="display:none"></div>
            </div>
            {{-- designation --}}
            
            <div class="col-md-6 mb-20">
                <label class="form-label text-sm mb-8">Designation <span class="text-danger">*</span></label>

                <select name="designation" class="form-control radius-8">
                    <option value="">Select Designation</option>

                    <option value="Head of Department">Head of Department</option>
                    <option value="Professor">Professor</option>
                    <option value="Assistant Professor">Assistant Professor</option>
                    <option value="Associate Professor">Associate Professor</option>
                    <option value="Lecturer">Lecturer</option>
                </select>

                <div class="invalid-feedback d-block designation-error" style="display:none"></div>
            </div>
            {{-- research_interest --}}

            <div class="col-md-6 mb-20">
                <label class="form-label text-sm mb-8">Research Interest ? <span class="text-danger">*</span></label>
                <input type="text" name="research_interest" class="form-control radius-8">
                <div class="invalid-feedback d-block research_interest-error" style="display:none"></div>
            </div>

            {{-- image --}}

            <div class="col-12 mb-20">
                <label class="form-label text-sm mb-8">Image</label>
                <input type="file" name="image" class="form-control">
            </div>
        </div>

        <div class="d-flex align-items-center justify-content-center gap-3 mt-16">
            <button type="button" class="btn border border-danger-600 text-danger-600 px-40 py-11 radius-8"
                data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary px-48 py-12 radius-8">Save</button>
        </div>
    </form>
</div>
