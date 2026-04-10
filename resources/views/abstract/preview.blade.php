@extends('layouts.web-layout')

@section('addStyle')
@endsection

@section('contents')
    <article class="sub-contents">
        <div class="page-tit-wrap inner-layer">
            <h3 class="page-tit">Abstract Submission</h3>
        </div>
        <div class="sub-conbox abs-write-conbox inner-layer">

            <div class="m-hide">

                <div class="write-form-wrap">
                    <form action="" method="post" id="register-frm" enctype="multipart/form-data" data-case="regist-preview" data-sid="{{ !empty($abs) ? $abs->sid : 0 }}">
                        <input type="hidden" name="round" value="{{ !empty($abs) ? $abs->round : $round }}" readonly>

                        @include("abstract.form.preview-frm")



                        <div class="btn-wrap text-center">

                            <a href="{{ route('abstracts.regist',['sid'=>$abs->sid]) }}" class="btn btn-type1 color-type1">Modify</a>
                            <button type="submit" class="btn btn-type1 color-type4">Final Submission</button>
                            @if( (request()->mode ?? '') == 'modify')
                                <a href="{{ route('main') }}" class="btn btn-type1 color-type7">Cancel</a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
            <div class="m-show">
                <div class="only-pc-wrap">
                    <img src="/assets/image/sub/ic_pconly.png" alt="">
                    <p>Only available on the PC</p>
                </div>
            </div>
        </div>
    </article>
@endsection

@section('addScript')
    <script>
        const form = '#register-frm';
        const dataUrl = '{{ route('abstracts.data') }}';

        const boardSubmit = () => {
            let ajaxData = newFormData(form);

            callMultiAjax(dataUrl, ajaxData);
        }

        $(document).on('click','.cancle', function(){
            if (confirm("Are you sure you want to cancel the abstract submission? All entered information will be cleared.")){
                location.href="{{ route('abstract.guideline') }}";
            }
        });

        $(document).on('keyup', '#captcha_input', function() {
            const _captcha_input = $(this).val();
            callNoneSpinnerAjax(dataUrl, {
                'case': 'captcha-compare',
                'captcha_input': _captcha_input,
            });
        });

        $(document).on('submit', form, function() {
            //캡챠
            @if(checkUrl() != 'admin')
            if (isEmpty($("#captcha_input").val())) {
                alert('Please enter Security Check.');
                $("#captcha_input").focus();
                return false;
            }
            if ( $("#captcha_input").data('chk') == 'N' ) {
                alert('Please check Security Check.');
                $("#captcha_input").focus();
                return false;
            }
            @endif

            boardSubmit();
        });
    </script>

@endsection
