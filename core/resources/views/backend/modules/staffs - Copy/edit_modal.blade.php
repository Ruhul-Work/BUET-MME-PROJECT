<div class="modal-header py-16 px-24 border-0" data-modal-key="staff-edit">
    <h5 class="modal-title">Edit Staff</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>

<div class="modal-body p-24">
    <form id="staffEditForm" action="{{ route('staff.update', $staff->id) }}" method="post" data-ajax="true" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            {{-- name --}}
            <div class="col-md-6 mb-20">
                <label class="form-label text-sm mb-8">Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control radius-8" placeholder="e.g. xyz" required
                       value="{{ old('name', $staff->name) }}">
                <div class="invalid-feedback d-block name-error" style="display:none"></div>
            </div>

            {{-- designation --}}
            <div class="col-md-6 mb-20">
                <label class="form-label text-sm mb-8">Designation <span class="text-danger">*</span></label>
                <select name="designation" id="designation" class="form-control radius-8" required>
                    <option value="">Select</option>
                    <option value="Head of Department" {{ old('designation', $staff->designation) === 'Head of Department' ? 'selected' : '' }}>Head of Department</option>
                    <option value="Professor" {{ old('designation', $staff->designation) === 'Professor' ? 'selected' : '' }}>Professor</option>
                    <option value="Associate Professor" {{ old('designation', $staff->designation) === 'Associate Professor' ? 'selected' : '' }}>Associate Professor</option>
                    <option value="Assistant Professor" {{ old('designation', $staff->designation) === 'Assistant Professor' ? 'selected' : '' }}>Assistant Professor</option>
                    <option value="Lecturer" {{ old('designation', $staff->designation) === 'Lecturer' ? 'selected' : '' }}>Lecturer</option>
                    <option value="Technical Officer" {{ old('designation', $staff->designation) === 'Technical Officer' ? 'selected' : '' }}>Technical Officer</option>
                    <option value="Support Staff" {{ old('designation', $staff->designation) === 'Support Staff' ? 'selected' : '' }}>Support Staff</option>
                </select>
                <div class="invalid-feedback d-block designation-error" style="display:none"></div>
            </div>

            {{-- phone --}}
            <div class="col-md-6 mb-20">
                <label class="form-label text-sm mb-8">Phone</label>
                <input type="text" name="phone" class="form-control radius-8" placeholder="+8801XXXXXXXXX"
                       value="{{ old('phone', $staff->phone) }}">
                <div class="invalid-feedback d-block phone-error" style="display:none"></div>
            </div>

            {{-- current image preview --}}
            <div class="col-md-6 mb-20">
                <label class="form-label text-sm mb-8">Current Image</label>
                <div>
                    @if(!empty($staff->image))
                        <img src="{{ asset($staff->image) }}" alt="{{ $staff->name }}" class="rounded-circle" style="width:72px;height:72px;object-fit:cover;">
                    @else
                        <div class="text-muted">No image uploaded</div>
                    @endif
                </div>

                {{-- checkbox to remove existing image --}}
                @if(!empty($staff->image))
                    <div class="form-check mt-8">
                        <input class="form-check-input" type="checkbox" name="remove_image" id="remove_image" value="1">
                        <label class="form-check-label" for="remove_image">Remove existing image</label>
                    </div>
                @endif
            </div>

            {{-- upload new image --}}
            <div class="col-12 mb-20">
                <label class="form-label text-sm mb-8">Replace Image</label>
                <input type="file" name="image" class="form-control">
                <div class="invalid-feedback d-block image-error" style="display:none"></div>
            </div>
        </div>

        <div class="d-flex align-items-center justify-content-center gap-3 mt-16">
            <button type="button" class="btn border border-danger-600 text-danger-600 px-40 py-11 radius-8" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary px-48 py-12 radius-8">Update</button>
        </div>
    </form>
</div>
