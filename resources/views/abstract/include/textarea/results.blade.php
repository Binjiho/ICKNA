<li>
    <div class="form-tit"><strong class="required">*</strong> Results</div>
    <div class="form-con">
        <input type="hidden" name="results_word" id="results_word" value="{{ $abs->results_word ?? 0 }}" class="tiny-word" readonly>
        <textarea name="results" id="results" class="form-item tinymce">{!! $abs->results ?? '' !!}</textarea>
    </div>
</li>