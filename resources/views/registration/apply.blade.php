@extends('layouts.web-layout')

@section('addStyle')
@endsection

@section('contents')
    <article class="sub-contents">
        <div class="page-tit-wrap inner-layer">
            <h3 class="page-tit">Online Registration</h3>
        </div>
        <div class="sub-conbox inner-layer">
            <div class="write-form-wrap regist-form-wrap">
                <form id="register-frm" action="" method="post" onsubmit="" data-sid="{{ !empty($reg->sid) ? $reg->sid : '' }}" data-case="registration-{{ !empty($reg->sid) ? 'modify' : 'create' }}">
                    <input type="hidden" name="user_sid" id="user_sid" value="{{ !empty($reg->sid) ? ($reg->user_sid ?? 0) : (thisUser()->sid ?? 0 ) }}" readonly>
                    <input type="hidden" name="round" id="round" value="{{ $round ?? 0 }}" readonly>
                    <input type="hidden" name="price_unit" id="price_unit" value="{{ $price_unit ?? '' }}" readonly>
                    <input type="hidden" name="tot_price" id="tot_price" value="{{ $reg->tot_price ?? 0 }}" readonly>

                    @include('registration.form.frm_'.$price_unit)


                    <div class="btn-wrap text-center">
                        <a href="{{ route('registration.guideline') }}" class="btn btn-type1 color-type1">Cancel</a>
                        <button type="submit" class="btn btn-type1 color-type4">Next</button>
                    </div>


                </form>
            </div>
        </div>
    </article>
@endsection

@section('addScript')
    <script>
        const form = '#register-frm';
        const dataUrl = '{{ route('registration.data') }}';

        //캡챠
        $(document).on('keyup', '#captcha_input', function() {
            const _captcha_input = $(this).val();
            callNoneSpinnerAjax(dataUrl, {
                'case': 'captcha-compare',
                'captcha_input': _captcha_input,
            });
        });



        const boardSubmit = () => {

            let ajaxData = newFormData(form);

            if( $(".tinymce").length > 0 ){
                ajaxData.append('purpose', tinymce.get('purpose').getContent());
            }
            callMultiAjax(dataUrl, ajaxData);
        }
    </script>

    @yield('reg-script')
@endsection
