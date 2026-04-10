<li>
    <div class="form-tit"><strong class="required">*</strong> Conclusions</div>
    <div class="form-con">
        <input type="hidden" name="conclusions_word" id="conclusions_word" value="{{ $abs->conclusions_word ?? 0 }}" class="tiny-word" readonly>
        <textarea name="conclusions" id="conclusions" class="form-item tinymce">{!! $abs->conclusions ?? '' !!}</textarea>
    </div>
</li>