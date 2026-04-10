@extends('layouts.web-layout')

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
                <div class="bg-box border-box">
                    <ul class="list-type list-type-dot">
                        <li>Refund requests can be accepted only if your registration fee has been paid by credit card/bank transfer.</li>
                        <li>If you’ve paid your registration fee, and you can’t check the receipt, please contact the email kna@neuro.or.kr.</li>
                        <li>You can check the result of your refund request on the ‘Registration’ page of ‘MY PAGE’. (It takes about few days to be processed.)</li>
                    </ul>
                </div>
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
                            <input type="text" name="bank_name" id="bank_name" value="" class="form-item">
                        </div>
                    </li>
                    <li>
                        <div class="form-tit">Account Holder’s Name <strong class="required">*</strong></div>
                        <div class="form-con">
                            <input type="text" name="account_name" id="account_name" value="" class="form-item">
                        </div>
                    </li>
                    <li>
                        <div class="form-tit">Bank Account Number <strong class="required">*</strong></div>
                        <div class="form-con">
                            <input type="text" name="bank_number" id="bank_number" value="" class="form-item">
                        </div>
                    </li>
                    @endif
                    <li>
                        <div class="form-tit">Reason for refund request <strong class="required">*</strong></div>
                        <div class="form-con">
                            <input type="text" name="refund_reason" id="refund_reason" value="" class="form-item">
                        </div>
                    </li>
                </ul>
            </div>
{{--            <div class="checkbox-wrap cst text-center">--}}
{{--                <label for="agree" class="checkbox-group">--}}
{{--                    <input type="checkbox" name="agree" id="agree" value="Y">I agree to submit refund request.--}}
{{--                </label>--}}
{{--            </div>--}}
            <div class="btn-wrap text-center">
                <a href="{{ route('mypage.registration') }}" class="btn btn-type1 color-type1">Cancel</a>
                <button type="submit" class="btn btn-type1 color-type4" >Complete</button>
            </div>

            </form>
        </div>
    </article>
@endsection

@section('addScript')
<script>
    const form = '#register-frm';
    const dataUrl = '{{ route('mypage.data') }}';

    const boardSubmit = () => {
        let ajaxData = newFormData(form);

        callMultiAjax(dataUrl, ajaxData);
    }

    $(document).on('submit', form, function () {

        @if( ($reg->pay_method ?? '') == 'B')
        if (isEmpty($("#bank_name").val())) {
            alert("Please enter Bank Name.");
            $("#bank_name").focus();
            return false;
        }
        if (isEmpty($("#account_name").val())) {
            alert("Please enter Account Holder’s Name.");
            $("#account_name").focus();
            return false;
        }
        if (isEmpty($("#bank_number").val())) {
            alert("Please enter Bank Account Number.");
            $("#bank_number").focus();
            return false;
        }
        @endif
        if (isEmpty($("#refund_reason").val())) {
            alert("Please enter Reason for refund request.");
            $("#refund_reason").focus();
            return false;
        }
        // if ( !$("#agree").is(":checked") ) {
        //     alert("Please check Agree.");
        //     $("#agree").focus();
        //     return false;
        // }

        boardSubmit();
    });
</script>
@endsection
