@extends('layouts.web-layout')

@section('addStyle')
@endsection

@section('contents')
    <article class="sub-contents">
        <div class="sub-conbox inner-layer">
            <div class="write-form-wrap regist-form-wrap">
                <form id="register-frm" action="" method="post" onsubmit="" data-sid="{{ !empty($reg->sid) ? $reg->sid : '' }}" data-case="preview-create">
                    <input type="hidden" name="user_sid" id="user_sid" value="{{ thisUser()->sid ?? 0 }}" readonly>
                    <input type="hidden" name="round" id="round" value="{{ $round ?? 0 }}" readonly>
                    <input type="hidden" name="price_unit" id="price_unit" value="{{ $price_unit ?? '' }}" readonly>
                    <input type="hidden" name="tot_price" id="tot_price" value="{{ $reg->tot_price ?? 0 }}" readonly>
                    <input type="hidden" name="tid" id="tid" value="" readonly>
                    <input type="hidden" name="amount" id="amount" value="" readonly>

                    @include('registration.form.preview_frm_'.$price_unit)

                    <div class="btn-wrap text-center">
                        <a href="{{ route('registration.guideline') }}" class="btn btn-type1 color-type1">Cancel</a>
                        <a href="{{ route('registration.apply',['sid'=>$reg->sid, 'price_unit'=>$reg->price_unit]) }}" class="btn btn-type1 color-type2">Modify</a>
                        <button type="submit" class="btn btn-type1 color-type4">Completed</button>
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

            const $frm = $('#register-frm');
            const payMethod = $("[name='pay_method']:checked").val();

            if(payMethod == 'C'){
                $.ajax({
                    type: "POST",
                    url: '{{ url('api/mobil/init') }}',
                    data: {
                        'price': '{{ $reg->tot_price ?? 0 }}',
                        'user_id': '{{ $reg->user->user_id ?? '' }}',
                        'user_name': '{{ $reg->user->name_kr ?? '' }}',
                        'product_name': "{{ env('APP_NAME') }} Registration",
                        'price_unit': $("#price_unit").val(),
                    },
                    beforeSend: function () {
                        spinnerShow();
                    },
                    complete: function () {
                        spinnerHide();
                    },
                    success: function (data) {
                        if (data && data.result['code'] == '0000') {
                            window.open(data.result['pay_url'], 'mobil_pay', 'width=820, height=600');
                        } else {
                            alert(data.result['message'] || '결제 초기화 실패');
                        }
                    },
                    error: function (error) {
                        // ajaxErrorData(error);
                        console.log(error);
                    }
                });

                    return false;
            }

            // 3. 그 외 (무통장 등) 일반 저장
            else {
                let ajaxData = newFormData($frm);
                callMultiAjax(dataUrl, ajaxData);
                return false;
            }

        }

        function paySubmit() {
            const $frm = $('#register-frm');
            callMultiAjax(dataUrl, newFormData($frm)); // 진짜 DB 저장
        }
    </script>

    @yield('reg-script')
@endsection
