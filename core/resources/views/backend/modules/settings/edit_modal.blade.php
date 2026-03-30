<div class="modal-header py-16 px-24 border-0" data-modal-key="settings-edit">
    <h5 class="modal-title">Edit Notice</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>

<div class="modal-body p-24" id="settings_modal">
    <form id="settingsEditForm" action="{{ route('settings.update', $settings->id) }}" method="post" data-ajax="true">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-6 mb-20">
                <label class="form-label text-sm mb-8">Key <span class="text-danger">*</span></label>
                <input type="text" name="key" class="form-control radius-8" value="{{ $settings->key }}"
                    placeholder="e.g. Address" required>
                <div class="invalid-feedback d-block name-error" style="display:none"></div>
            </div>

            <div class="col-md-6 mb-20">
                <label class="form-label text-sm mb-8">Value<span class="text-danger">*</span></label>
                <input type="text" name="value" class="form-control radius-8" required
                    value="{{ $settings->value }}">
                <div class="invalid-feedback d-block name-error" style="display:none"></div>
            </div>

           

            <div class="d-flex align-items-center justify-content-center gap-3 mt-16">
                <button type="button" class="btn border border-danger-600 text-danger-600 px-40 py-11 radius-8"
                    data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary px-48 py-12 radius-8">Save</button>
            </div>
    </form>
</div>
<script>
    $('#notice_category').select2({
        dropdownParent: $('#notice_modal'), // Ensure the dropdown is within the modal
        ajax: {
            url: '{{ route('noticeCategory.select2') }}',
            dataType: 'json',
            processResults: function(data) {
                console.log(data);
                return {
                    results: data.results.map(item => ({
                        id: item.id,
                        text: item.text
                    }))
                };
            }
        }
    });
</script>
