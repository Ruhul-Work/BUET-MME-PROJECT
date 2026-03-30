<div class="modal-header py-16 px-24 border-0" data-modal-key="downloads-edit">
    <h5 class="modal-title">Edit Downloads</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>

<div class="modal-body p-24" id="downloads_modal">
    <form id="downloadsEditForm" action="{{ route('downloads.update', $downloads->id) }}" method="post" data-ajax="true">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-6 mb-20">
                <label class="form-label text-sm mb-8">Title <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control radius-8" value="{{ $downloads->title }}"
                    placeholder="e.g. Undergraduate Admission" required>
                <div class="invalid-feedback d-block name-error" style="display:none"></div>
            </div>

               <div class="col-md-6 mb-20">
                <label class="form-label text-sm mb-8">Category <span class="text-danger">*</span></label>
                <select name="download_category_id" id="download_category_id" class="form-control js-s2-ajax" 
                  data-url="{{ route('downloadCategory.select2') }}"
                    data-placeholder="Select Download Category">  

                    <option value="{{$downloads->download_category_id}}" selected>{{$downloads->category->name}}</option>


                </select>
            </div>

            <div class="col-md-6 mb-20">
                <label class="form-label text-sm mb-8">Upload Date<span class="text-danger">*</span></label>
                <input type="date" name="upload_date" class="form-control radius-8" required
                    value="{{ $downloads->upload_date }}">
                <div class="invalid-feedback d-block name-error" style="display:none"></div>
            </div>

            <div class="col-md-6 mb-20">
                <label class="form-label text-sm mb-8">Downloadable File</label>
                <input type="file" name="notice_file" class="form-control radius-8 p-1">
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
    window.S2.auto()
</script>
