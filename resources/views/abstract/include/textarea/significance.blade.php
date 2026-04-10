<li>
    <div class="form-tit"><strong class="required">*</strong> Background & Significance</div>
    <div class="form-con">
        <input type="hidden" name="significance_word" id="significance_word" value="{{ $abs->significance_word ?? 0 }}" class="tiny-word" readonly>
        <textarea name="significance" id="significance" class="form-item tinymce">{!! $abs->significance ?? '' !!}</textarea>
    </div>
</li>