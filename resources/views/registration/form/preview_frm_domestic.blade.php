<fieldset>
    <legend class="hide">Online Registration Overseas step01</legend>
    <div class="bg-info-box">
        <spna class="icon"><img src="/assets/image/sub/ic_regist_warn.png" alt=""></spna>Please make sure your information is correct.
    </div>
    <div class="sub-tit-wrap">
        <h3 class="sub-tit">Personal Information</h3>
    </div>
    <ul class="write-wrap">
        <li>
            <div class="form-tit">Name</div>
            <div class="form-con">
                {{ $reg->user->first_name ?? '' }} {{ $reg->user->last_name ?? '' }}
            </div>
        </li>
        <li>
            <div class="form-tit">Affiliation</div>
            <div class="form-con">
                {{ $reg->user->sosok_en ?? '' }}
            </div>
        </li>
        @php
            $targetUser = !empty($reg->sid) ? $reg->user : thisUser();
            $showLicense = ($targetUser->license_yn ?? 'N') != 'N';
        @endphp
        @if($showLicense)
        <li>
            <div class="form-tit">License number</div>
            <div class="form-con">
                {{ $reg->user->license_number ?? '' }}
            </div>
        </li>
        @endif
        <li>
            <div class="form-tit">ID (E-mail)</div>
            <div class="form-con">
                {{ $reg->user->user_id ?? '' }}
            </div>
        </li>
        <li>
            <div class="form-tit">Mobile phone</div>
            <div class="form-con">
                @php
                    if(!empty($reg->sid)){
                       $cnum = $userConfig['country_kr'][$reg->user->country ?? '']['cnum'] ?? '';
                    }else{
                       $cnum = $userConfig['country_kr'][thisUser()->country ?? '']['cnum'] ?? '';
                    }
                @endphp
                +{{ $cnum ?? '' }} {{ $reg->user->mobile ?? '' }}
            </div>
        </li>
        <li>
            <div class="form-tit">대한신경과학회 회원</div>
            <div class="form-con">
                @if( ($reg->user_chk ?? '') == 'N')
                    미인증
                @else
                    인증완료 (<span class="text-blue">{{ $reg->neuro_id ?? '' }}</span>)
                @endif
            </div>
        </li>
    </ul>
    <div class="sub-tit-wrap">
        <h3 class="sub-tit">Registration Fees</h3>
    </div>
    <div class="table-wrap">
        <table class="cst-table">
            <colgroup>
                <col style="width: 50%;">
                <col style="width: 50%;">
            </colgroup>
            <thead>
            <tr>
                <th><strong>Category</strong></th>
                <th>Pre-Registration</th>
            </tr>
            </thead>
            <tbody>
            @foreach($registrationConfig['category'][$price_unit] as $key => $val)
                @php
                    $price = $registrationConfig['price'][$price_unit][$key][$reg->round] ?? 0;
                    $price_text = $registrationConfig['price_unit'][$price_unit];
                    $price_text .= ' '.number_format($price);
                    if($price < 1){
                        $price_text = "Waved";
                    }

                @endphp
                <tr >
                    <th><strong>{{ $val }}</strong></th>
                    <td>
                        <div class="radio-wrap cst text-center">
                            <label for="category_{{ $key }}" class="radio-group">
                                <input type="radio" name="category" id="category_{{ $key }}" {{ ($reg->category ?? '') == $key ? 'checked' : 'disabled' }}>
                                {{ $price_text ?? '' }}
                            </label>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="price-box">
        <strong>Total Amount : <span class="text-red">
                @php
                    $total_price_text = $registrationConfig['price_unit'][$reg->price_unit ?? ''] ?? '';
                    $total_price_text .= " ". number_format($reg->tot_price ?? 0);

                    if($reg->tot_price < 1){
                        $total_price_text = "Free";
                    }
                @endphp
                {{ $total_price_text ?? '' }}</span></strong>
    </div>

    <div class="pay_div" style="{{ ($reg->tot_price ?? 0) > 0 ? '' : 'display:none;' }}">

    <div class="sub-tit-wrap" style="margin-top: 70px;">
        <h3 class="sub-tit">Registration Payment<br><span class="help-text text-skyblue">* Choose your preference of payment method.</span></h3>
    </div>
    <ul class="write-wrap">
        <li>
            <div class="form-tit">Payment Method</div>
            <div class="form-con">
                <div class="radio-wrap cst">
                    @foreach($registrationConfig['pay_method'] as $key => $val)
                        @continue( $key == 'F')
                        <label for="pay_method_{{ $key }}" class="radio-group"><input type="radio" name="pay_method" id="pay_method_{{ $key }}" value="{{ $key }}" {{ ($reg->pay_method ?? '') == $key ? 'checked' : '' }}>{{ $val }}</label>
                    @endforeach
                </div>
            </div>
        </li>

        <li class="bank_li" style="{{ ($reg->pay_method ?? '') == 'B' ? '' : 'display:none;' }}">
            <div class="form-tit">Sender's Name <strong class="required">*</strong></div>
            <div class="form-con">
                <input type="text" name="send_name" id="send_name" value="{{ $reg->send_name ?? '' }}" class="form-item">
            </div>
        </li>
        <li class="bank_li" style="{{ ($reg->pay_method ?? '') == 'B' ? '' : 'display:none;' }}">
            <div class="form-tit">Remittance Date <strong class="required">*</strong></div>
            <div class="form-con">
                <input type="text" name="send_date" id="send_date" value="{{ $reg->send_date ?? '' }}" class="form-item" datepicker>
            </div>
        </li>
        <li class="bank_li" style="{{ ($reg->pay_method ?? '') == 'B' ? '' : 'display:none;' }}">
            <div class="form-tit">Name of Bank</div>
            <div class="form-con">
                TBD
            </div>
        </li>
        <li class="bank_li" style="{{ ($reg->pay_method ?? '') == 'B' ? '' : 'display:none;' }}">
            <div class="form-tit">Account Number</div>
            <div class="form-con">
                TBD
            </div>
        </li>
        <li class="bank_li" style="{{ ($reg->pay_method ?? '') == 'B' ? '' : 'display:none;' }}">
            <div class="form-tit">Beneficiary</div>
            <div class="form-con">
                TBD
            </div>
        </li>
        <li class="bank_li" style="{{ ($reg->pay_method ?? '') == 'B' ? '' : 'display:none;' }}">
            <div class="form-tit">SWIFT Code</div>
            <div class="form-con">
                TBD
            </div>
        </li>
    </ul>

    </div>

    @if(checkUrl() != 'admin')
        <div class="sub-tit-wrap">
            <h3 class="sub-tit">Preventing Automation Program Entry</h3>
        </div>
        <ul class="write-wrap">
            <li>
                <div class="form-con">
                    @include('components.captcha')
                    <p class="text-blue mt-10">* For information security, you can register as a member after entering the text written above.</p>
                </div>
            </li>
        </ul>
    @endif

</fieldset>

@section('reg-script')
    <script>
        $(document).on('click', '[name=pay_method]', function() {
            const _val = $(this).val();
            $(".bank_li").hide();

            if(_val == 'B'){
                $(".bank_li").show();
            }else{
                $("[name=send_name]").val('');
                $("[name=send_date]").val('');
            }
        });


        $(document).on('submit', form, function () {

            @if( ($reg->tot_price ?? 0) > 0 )

                if ( !$("[name='pay_method']").is(":checked") ) {
                    alert('Please choose Payment Method.');
                    $("[name='pay_method']").focus();
                    return false;
                }
            @endif

            if ( $("[name='pay_method']:checked").val() == 'B' ) {
                if (isEmpty($("#send_name").val())) {
                    alert("Please enter Sender's Name.");
                    $("#send_name").focus();
                    return false;
                }

                if (isEmpty($("#send_date").val())) {
                    alert("Please enter Remittance Date.");
                    $("#send_date").focus();
                    return false;
                }
            }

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
