<li>
    <div class="form-tit"><strong class="required">*</strong> Methods</div>
    <div class="form-con">
        <input type="hidden" name="methods_word" id="methods_word" value="{{ $abs->methods_word ?? 0 }}" class="tiny-word" readonly>
        <textarea name="methods" id="methods" class="form-item tinymce">{!! $abs->methods ?? '' !!}</textarea>
    </div>
</li>