<li>
    <div class="form-tit"><strong class="required">*</strong> Case</div>
    <div class="form-con">
        <input type="hidden" name="cases_word" id="cases_word" value="{{ $abs->cases_word ?? 0 }}" class="tiny-word" readonly>
        <textarea name="cases" id="cases" class="form-item tinymce">{!! $abs->cases ?? '' !!}</textarea>
    </div>
</li>