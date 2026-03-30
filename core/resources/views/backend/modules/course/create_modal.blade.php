<div class="modal-header py-16 px-24 border-0" data-modal-key="course-create">
    <h5 class="modal-title">Add Course</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>

<div class="modal-body p-24">
    <form id="courseCreateForm" action="{{ route('program.courses.store') }}" method="post" data-ajax="true"
        enctype="multipart/form-data">
        @csrf
        <div class="row">
            {{-- Subject Type --}}
            {{-- <div class="col-md-6 mb-20">
                <label class="form-label text-sm mb-8">Subject Type</label>
                <select name="subject_type" class="form-control" required>
                    <option value="">-- Select Subject Type --</option>
                    <option value="theory"
                        {{ old('subject_type', $course->subject_type ?? '') == 'theory' ? 'selected' : '' }}>
                        Theory
                    </option>
                    <option value="sessional"
                        {{ old('subject_type', $course->subject_type ?? '') == 'sessional' ? 'selected' : '' }}>
                        Sessional
                    </option>
                    <option value="both"
                        {{ old('subject_type', $course->subject_type ?? '') == 'both' ? 'selected' : '' }}>
                        Both
                    </option>
                </select>
            </div> --}}

            {{-- Course Category --}}
            <div class="col-md-6 mb-20">
                <label class="form-label text-sm mb-8">Course Category <span class="text-danger">*</span></label>
                <select name="course_category_id" id="course_category" class="form-control js-s2-ajax"
                    data-url="{{ route('program.courseCategories.select2') }}"
                    data-placeholder="Select Course Category">
                </select>
            </div>

            {{-- title --}}
            <div class="col-md-6 mb-20">
                <label class="form-label text-sm mb-8">Title <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control radius-8" placeholder=" " required>
                <div class="invalid-feedback d-block title-error" style="display:none"></div>
            </div>

            {{-- slug --}}
            <div class="col-md-6 mb-20">
                <label class="form-label text-sm mb-8">Slug</label>
                <input type="text" name="slug" class="form-control radius-8" placeholder="">
                <div class="invalid-feedback d-block slug-error" style="display:none"></div>
            </div>

            {{-- program_type --}}
            <div class="col-md-6 mb-20">
                <label class="form-label text-sm mb-8">Program Type <span class="text-danger">*</span></label>
                <select name="program_type" id="program_type" class="form-control radius-8" required>
                    <option value="">Select</option>
                    <option value="graduate">Graduate</option>
                    <option value="undergraduate">Undergraduate</option>
                    <option value="postgraduate">Postgraduate</option>
                    <option value="certification">Certification</option>
                </select>
                <div class="invalid-feedback d-block program_type-error" style="display:none"></div>
            </div>

            {{-- level --}}
            <div class="col-md-6 mb-20">
                <label class="form-label text-sm mb-8">Level</label>
                <select name="level" class="form-control">
                    <option value="">-- Select Level --</option> {{-- default placeholder --}}
                    @for ($i = 1; $i <= 4; $i++)
                        {{-- change 4 to your max level --}}
                        <option value="{{ $i }}"
                            {{ old('level', $course->level ?? 1) == $i ? 'selected' : '' }}>
                            Level {{ $i }}
                        </option>
                    @endfor
                </select>
            </div>

            {{-- term --}}
            <div class="col-md-6 mb-20">
                <label class="form-label text-sm mb-8">Term</label>
                <select name="term" class="form-control">
                    <option value="">-- Select Term --</option> {{-- default placeholder --}}
                    @for ($t = 1; $t <= 2; $t++)
                        {{-- change if trimester --}}
                        <option value="{{ $t }}"
                            {{ old('term', $course->term ?? 1) == $t ? 'selected' : '' }}>
                            Term {{ $t }}
                        </option>
                    @endfor
                </select>
            </div>

            {{-- Course Code --}}
            <div class="col-md-6 mb-20">
                <label class="form-label text-sm mb-8">Course Code <span class="text-danger">*</span></label>
                <input type="text" name="course_code" class="form-control radius-8" required>
                <div class="invalid-feedback d-block course_code-error" style="display:none"></div>
            </div>

            {{-- Credit --}}
            <div class="col-md-6 mb-20">
                <label class="form-label text-sm mb-8">Credit<span class="text-danger">*</span></label>
                <input type="number" name="credit" class="form-control radius-8" required>
                <div class="invalid-feedback d-block credit-error" style="display:none"></div>
            </div>

            {{-- Description --}}
            <div class="col-md-6 mb-20">
                <label class="form-label text-sm mb-8">Description<span class="star-sign">*</span></label>
                <textarea name="description" class="form-control radius-8" required> </textarea>
                <div class="invalid-feedback d-block description-error" style="display:none"></div>
            </div>
        </div>

        <div class="d-flex align-items-center justify-content-center gap-3 mt-16">
            <button type="button" class="btn border border-danger-600 text-danger-600 px-40 py-11 radius-8"
                data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary px-48 py-12 radius-8">Save</button>
        </div>
    </form>
</div>


<script>
    (function() {
        function slugify(text) {
            return text
                .toString()
                .normalize('NFKD')
                .replace(/[\u0300-\u036F]/g, '')
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
        }

        const titleInput = document.querySelector('[name="title"]');
        const slugInput = document.querySelector('[name="slug"]');

        if (!titleInput || !slugInput) return;

        let lastAutoSlug = slugInput.value.trim();

        titleInput.addEventListener('input', function() {
            const title = this.value.trim();
            if (!title) return;

            const newSlug = slugify(title);

            // update slug only if user hasn't manually edited it
            if (!slugInput.value || slugInput.value === lastAutoSlug) {
                slugInput.value = newSlug;
                lastAutoSlug = newSlug;
            }
        });

    })();
    window.S2.auto();
</script>
