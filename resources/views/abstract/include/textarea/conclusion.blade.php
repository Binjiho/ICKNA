<li>
    <div class="form-tit"><strong class="required">*</strong> Conclusion</div>
    <div class="form-con">
        <input type="hidden" name="conclusion_word" id="conclusion_word" value="{{ $abs->conclusion_word ?? 0 }}" class="tiny-word" readonly>
        <textarea name="conclusion" id="conclusion" class="form-item tinymce">{!! $abs->conclusion ?? '' !!}</textarea>
    </div>
</li>