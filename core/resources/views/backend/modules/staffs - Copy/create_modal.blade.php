<div class="modal-header py-16 px-24 border-0" data-modal-key="staff-create">
    <h5 class="modal-title">Add Staff</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>

<div class="modal-body p-24">
    <form id="staffCreateForm" action="{{ route('staff.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="row">
            {{-- name --}}
            <div class="col-md-6 mb-20">
                <label class="form-label text-sm mb-8">Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control radius-8" placeholder="e.g. xyz" required>
                <div class="invalid-feedback d-block name-error" style="display:none"></div>
            </div>

            {{-- designation --}}

            <div class="col-md-6 mb-20">
                <label class="form-label text-sm mb-8">Designation <span class="text-danger">*</span></label>
                <select name="designation" id="designation" class="form-control radius-8" required>
                    <option value="">Select</option>
                    <option value="Head of Department">Head of Department</option>
                    <option value="Professor">Professor</option>
                    <option value="Associate Professor">Associate Professor</option>
                    <option value="Assistant Professor">Assistant Professor</option>
                    <option value="Lecturer">Lecturer</option>
                    <option value="Technical Officer">Technical Officer</option>
                    <option value="Support Staff ">support Staff </option>
                </select>
                <div class="invalid-feedback d-block designation-error" style="display:none"></div>
            </div>

            {{-- phone --}}
            <div class="col-md-6 mb-20">
                <label class="form-label text-sm mb-8">Phone</label>
                <input type="text" name="phone" class="form-control radius-8" placeholder="+8801XXXXXXXXX">
                <div class="invalid-feedback d-block phone-error" style="display:none"></div>
            </div>

            {{-- image --}}
            <div class="col-12 mb-20">
                <label class="form-label text-sm mb-8">Image</label>
                <input type="file" name="image" class="form-control">
            </div>


            <div class="d-flex align-items-center justify-content-center gap-3 mt-16">
                <button type="button" class="btn border border-danger-600 text-danger-600 px-40 py-11 radius-8"
                    data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary px-48 py-12 radius-8">Save</button>
            </div>
    </form>
</div>


<script>
    // put this once (global script). It uses namespaced events and removes previous handler first.
    $(document).off('submit.ajaxForm', "form[data-ajax='true']").on('submit.ajaxForm', "form[data-ajax='true']",
        function(e) {
            e.preventDefault();
            e.stopPropagation();

            const form = $(this);

            // Prevent double-binding / double-submit
            if (form.data('submitting')) {
                console.warn('Form already submitting — ignoring duplicate submit.');
                return;
            }
            form.data('submitting', true);

            // Disable submit buttons to prevent double click
            const $submit = form.find('button[type="submit"], input[type="submit"]');
            $submit.prop('disabled', true);

            const url = form.attr('action');
            const method = (form.attr('method') || 'POST').toUpperCase();
            const formData = new FormData(this);

            $.ajax({
                url: url,
                method: method,
                data: formData,
                processData: false,
                contentType: false,
                cache: false,
                dataType: 'json',
                beforeSend: function() {
                    // optional: show a loader
                },
                success: function(response) {
                    // call onSuccess callback if provided as data-attribute
                    const onSuccess = form.data('onsuccess');
                    if (onSuccess && typeof window[onSuccess] === 'function') {
                        window[onSuccess](response);
                    } else {
                        // generic feedback
                        console.log('AJAX success:', response);
                    }

                    // close modal if your UI expects that
                    form.closest('.modal').find('.btn-close').click();
                },
                error: function(xhr) {
                    // clear previous errors
                    form.find('.invalid-feedback').hide().text('');

                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        const errors = xhr.responseJSON.errors;
                        $.each(errors, function(key, messages) {
                            // show error in .{field}-error element if present
                            const $errEl = form.find('.' + key + '-error');
                            if ($errEl.length) {
                                $errEl.text(messages[0]).show();
                            } else {
                                // fallback: append to top of form
                                form.prepend('<div class="alert alert-danger">' + messages[0] +
                                    '</div>');
                            }
                        });
                    } else {
                        // generic error
                        console.error(xhr);
                        alert('An error occurred. Check console & network tab.');
                    }
                },
                complete: function() {
                    form.data('submitting', false);
                    $submit.prop('disabled', false);
                    // optional: hide loader
                }
            });
        });
</script>
