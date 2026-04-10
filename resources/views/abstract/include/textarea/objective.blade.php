<li>
    <div class="form-tit"><strong class="required">*</strong> Background & Objective</div>
    <div class="form-con">
        <input type="hidden" name="objective_word" id="objective_word" value="{{ $abs->objective_word ?? 0 }}" class="tiny-word" readonly>
        <textarea name="objective" id="objective" class="form-item tinymce">{!! $abs->objective ?? '' !!}</textarea>
    </div>
</li>