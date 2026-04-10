<fieldset>
    <legend class="hide">Online Registration Overseas step01</legend>
    <div class="sub-tit-wrap">
        <h3 class="sub-tit">Personal Information</h3>
    </div>
    <ul class="write-wrap">
        <li>
            <div class="form-tit">Name</div>
            <div class="form-con">
                {{ !empty($reg->sid) ? $reg->user->first_name : (thisUser()->first_name ?? '') }} {{ !empty($reg->sid) ? $reg->user->last_name : (thisUser()->last_name ?? '') }}
            </div>
        </li>
        <li>
            <div class="form-tit">Affiliation</div>
            <div class="form-con">
                {{ !empty($reg->sid) ? $reg->user->affiliation : (thisUser()->affiliation ?? '') }}
            </div>
        </li>
        <li>
            <div class="form-tit">ID (E-mail)</div>
            <div class="form-con">
                {{ !empty($reg->sid) ? ($reg->user->user_id ?? '') : (thisUser()->user_id ?? '') }}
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
                +{{ $cnum ?? '' }} {{ !empty($reg->sid) ? ($reg->user->mobile ?? '') : (thisUser()->mobile ?? '') }}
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
                <th>{{ $registrationConfig['round'][$round] }}-Registration</th>
            </tr>
            </thead>
            <tbody>

            @foreach($registrationConfig['category'][$price_unit] as $key => $val)
                @php
                    $price = $registrationConfig['price'][$price_unit][$key][$round] ?? 0;
                    $price_text = $registrationConfig['price_unit'][$price_unit];
                    $price_text .= ' '.number_format($price);
                    if($price < 1){
                        $price_text = "Waved";
                    }

                    // 회원 전용/비회원 전용 구분을 위한 클래스 설정
                    $member_cates = $registrationConfig['member_category'];
                    $cate_class = in_array($key, $member_cates) ? 'cate-member' : 'cate-non';
                @endphp
                <tr class="cate-row {{ $cate_class }} is-dim">
                    <th>
                        <strong>{{ $val }}</strong>
                        @if($key == 'Q')
                            <br><span class="help-text text-gray">(including nurses, technicians, and allied health professionals)</span>
                        @endif
                    </th>
                    <td>
                        <div class="radio-wrap cst text-center">
                            <label for="category_{{ $key }}" class="radio-group">
                                <input type="radio" name="category" id="category_{{ $key }}" value="{{ $key }}" data-price="{{ $price ?? 0 }}">
                                {{ $price_text ?? '' }}
                            </label>
                        </div>
                    </td>
                </tr>
            @endforeach

            </tbody>
        </table>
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
        function setTotalPrice()
        {
            const _cate_price = Number($("[name='category']:checked").data('price')) || 0;
            console.log(_cate_price);
            $("#tot_price").val(_cate_price);
            // $("#tot_price_text").html(_cate_price.toLocaleString());
        }



        $(document).on('click', "[name='category']", function () {
            setTotalPrice();
        });

        $(document).on('submit', form, function () {
            if ( !$("[name='category']").is(":checked") ) {
                alert('Please choose category.');
                $("[name='category']").focus();
                return false;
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