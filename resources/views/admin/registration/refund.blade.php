@extends('layouts.popup-layout')

@section('addStyle')
@endsection

@section('contents')
    <article class="sub-contents">

        <div class="sub-conbox inner-layer">

            <form action="" method="post" id="register-frm" enctype="multipart/form-data" data-case="registration-refund" data-sid="{{ !empty($reg) ? $reg->sid : 0 }}">

                <div class="sub-tit-wrap">
                    <h3 class="sub-tit">Refund request form for ICKNA 2026 registration fee</h3>
                </div>
                <div class="regist-form-wrap">

                    <ul class="write-wrap">
                        <li>
                            <div class="form-tit">Registration No.</div>
                            <div class="form-con">
                                {{ $reg->reg_num ?? '' }}
                            </div>
                        </li>
                        <li>
                            <div class="form-tit">Name</div>
                            <div class="form-con">
                                {{ $reg->user->first_name ?? '' }}     {{ $reg->user->last_name ?? '' }}
                            </div>
                        </li>
                        <li>
                            <div class="form-tit">ID (E-mail)</div>
                            <div class="form-con">
                                {{ $reg->user->user_id ?? '' }}
                            </div>
                        </li>
                        <li>
                            <div class="form-tit">Country</div>
                            <div class="form-con">
                                {{ $userConfig['country_kr'][$reg->user->country ?? '']['cn'] ?? '' }}
                            </div>
                        </li>
                        <li>
                            <div class="form-tit">Payment Method</div>
                            <div class="form-con">
                                {{ $registrationConfig['pay_method'][$reg->pay_method ?? ''] ?? '' }}
                            </div>
                        </li>
                        <li>
                            <div class="form-tit">Payment Date</div>
                            <div class="form-con">
                                {{ $reg->payment_at ?? '' }}
                            </div>
                        </li>
                        @if( ($reg->pay_method ?? '') == 'B')
                            <li>
                                <div class="form-tit">Bank Name <strong class="required">*</strong></div>
                                <div class="form-con">
                                    {{ $reg->bank_name ?? '' }}
                                </div>
                            </li>
                            <li>
                                <div class="form-tit">Account Holder’s Name <strong class="required">*</strong></div>
                                <div class="form-con">
                                    {{ $reg->account_name ?? '' }}

                                </div>
                            </li>
                            <li>
                                <div class="form-tit">Bank Account Number <strong class="required">*</strong></div>
                                <div class="form-con">
                                    {{ $reg->bank_number ?? '' }}

                                </div>
                            </li>
                        @endif
                        <li>
                            <div class="form-tit">Reason for refund request <strong class="required">*</strong></div>
                            <div class="form-con">
                                {{ $reg->refund_reason ?? '' }}

                            </div>
                        </li>
                    </ul>
                </div>
                <div class="checkbox-wrap cst text-center">
                    <label for="agree" class="checkbox-group">
                        <input type="checkbox" name="agree" id="agree" value="Y" {{ ($reg->agree ?? '') == 'Y' ? 'checked' : '' }}>I agree to submit refund request.
                    </label>
                </div>
                <div class="btn-wrap text-center">
                    <a href="javascript:self.close();" class="btn btn-type1 color-type1">Cancel</a>
                </div>

            </form>
        </div>
    </article>
@endsection

@section('addScript')
    <script>
        const form = '#register-frm';
        const dataUrl = '{{ route('abstracts.data') }}';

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
                ajaxData.append('methods', tinymce.get('methods').getContent());
                ajaxData.append('results', tinymce.get('results').getContent());
                ajaxData.append('conclusion', tinymce.get('conclusion').getContent());
            }
            callMultiAjax(dataUrl, ajaxData);
        }
    </script>

@endsection
