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
                {{ $reg->user->affiliation ?? '' }}
            </div>
        </li>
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
                <tr>
                    <th>
                        <strong>{{ $val }}</strong>
                        @if($key == 'Q')
                            <br><span class="help-text text-gray">(including nurses, technicians, and allied health professionals)</span>
                        @endif
                    </th>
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
        <strong>Total Amount : <span class="text-red">{{ $registrationConfig['price_unit'][$reg->price_unit ?? ''] ?? '' }} {{ number_format($reg->tot_price ?? 0) }}</span></strong>
    </div>
    <div class="sub-tit-wrap">
        <h3 class="sub-tit">Registration Payment</h3>
    </div>
    <ul class="write-wrap">
        <li>
            <div class="form-tit">Payment Method</div>
            <div class="form-con">
                <div class="radio-wrap cst">
                    @foreach($registrationConfig['pay_method'] as $key => $val)
                        @continue( $key == 'B')
                        @continue( $key == 'F')
                        <label for="pay_method_{{ $key }}" class="radio-group"><input type="radio" name="pay_method" id="pay_method_{{ $key }}" {{ ($reg->pay_method ?? '') == $key ? 'checked' : '' }} value="{{ $key  }}">{{ $val }}</label>
                    @endforeach
                </div>
            </div>
        </li>
    </ul>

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
        $(document).on('submit', form, function () {
            @if( ($reg->tot_price ?? 0) > 0 )

                if ( !$("[name='pay_method']").is(":checked") ) {
                    alert('Please choose Payment Method.');
                    $("[name='pay_method']").focus();
                    return false;
                }
            @endif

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

            //해외결제 카드 승인 X
            boardSubmit();
        });
    </script>
@endsection