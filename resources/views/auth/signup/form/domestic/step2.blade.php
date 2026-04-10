<fieldset>
    <legend class="hide">Sign-Up</legend>
    <div class="sub-tit-wrap">
        <h3 class="sub-tit font-sebang">Create Account</h3>
    </div>
    <div class="write-wrap">
        <ul>
            <li>
                <div class="form-tit"><strong class="required">*</strong> Country</div>
                <div class="form-con">
                    <input type="hidden" name="country" value="KR" readonly>
                    Korea, Republic of
                </div>
            </li>

            @if( CheckUrl() === 'admin' || request()->routeIs('mypage*') )
                <li>
                    <div class="form-tit"><strong class="required">*</strong> ID (Email)</div>
                    <div class="form-con">
                        <div class="form-group has-btn">
                            {{ $user->user_id ?? '' }}
                        </div>
                        <p class="help-text text-blue mt-10">
                            ※ Please make sure to enter a valid e-mail address, which will serve as your ID as well as the contact point.
                        </p>
                    </div>
                </li>
            @else
                <li>
                    <div class="form-tit"><strong class="required">*</strong> ID (Email)</div>
                    <div class="form-con">
                        <div class="form-group has-btn">
                            <input type="text" name="user_id" id="user_id" class="form-item" data-chk="N" emailOnly>
                            <a href="javascript:;" id="uid_chk" class="btn btn-small color-type1">Check availability of this ID</a>
                        </div>
                        <p class="help-text text-blue mt-10">
                            ※ Please make sure to enter a valid e-mail address, which will serve as your ID as well as the contact point.
                        </p>
                    </div>
                </li>

            @endif

            @if( CheckUrl() === 'admin' )


            @else
                <li>
                    <div class="form-tit"><strong class="required">*</strong> 비밀번호</div>
                    <div class="form-con">
                        <input type="password" name="password" id="password" class="form-item" >
                    </div>
                </li>
                <li>
                    <div class="form-tit"><strong class="required">*</strong> 비밀번호 확인</div>
                    <div class="form-con">
                        <input type="password" name="repassword" id="repassword" class="form-item" >
                    </div>
                </li>
            @endif

            <li>
                <div class="form-tit"><strong class="required">*</strong> 성명 (국문)</div>
                <div class="form-con">
                    <input type="text" name="name_kr" id="name_kr" value="{{ $user->name_kr ?? '' }}" class="form-item" onlyKo>
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> 성명 (영문)</div>
                <div class="form-con">
                    <div class="form-group n2">
                        <input type="text" name="first_name" id="first_name" value="{{ $user->first_name ?? '' }}" class="form-item" placeholder="First Name" enname>
                        <input type="text" name="last_name" id="last_name" value="{{ $user->last_name ?? '' }}" class="form-item" placeholder="Last Name" enname>
                    </div>
                    <p class="help-text text-blue mt-10">
                        ※ 표기 예시 :  Gil Dong Hong
                    </p>
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> 생년월일</div>
                <div class="form-con">
                    <input type="text" name="birthday" id="birthday" value="{{ $user->birthday ?? '' }}" class="form-item" datepicker readonly>
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> 의사면허번호</div>
                <div class="form-con">
                    <div class="form-group has-btn">
                        <input type="text" name="license_number" id="license_number" value="{{ $user->license_number ?? '' }}" class="form-item" data-chk="{{ !empty($user) && ($user->license_yn ?? '') != 'N' ? 'Y' : 'N' }}" onlyNumber {{ !empty($user) && ($user->license_yn ?? '') == 'N' ? 'disabled' : '' }}>
                        <a href="javascript:;" id="license_chk" class="btn btn-small color-type1">면허번호 중복확인</a>
                    </div>
                    <div class="checkbox-wrap cst mt-10">
                        <label for="license_yn_N" class="checkbox-group">
                            <input type="checkbox" name="license_yn" id="license_yn_N" value="N" {{ ($user->license_yn ?? '') == 'N' ? 'checked' : '' }}> 없음 <span class="text-blue">※ 의사면허번호가 없으신 경우 없음 체크해주세요.</span>
                        </label>
                    </div>
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> 구분</div>
                <div class="form-con">
                    <div class="radio-wrap cst">
                        @foreach($userConfig['gubun'] as $key => $val)
                            <label for="gubun_{{ $key }}" class="radio-group">
                                <input type="radio" name="gubun" id="gubun_{{ $key }}" value="{{ $key }}" {{ ($user->gubun ?? '') == $key ? 'checked' : '' }}>{{ $val }}
                            </label>

                        @endforeach
                    </div>
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong>
                    소속</div>
                <div class="form-con">
                    <div class="form-group">
                        <select name="sosok" id="sosok" class="form-item">
                            <option value="">:::: Selected :::::</option>
                            @foreach($userConfig['sosok'] as $key => $val)
                                <option value="{{ $key }}" {{ ($user->sosok ?? '') == $key ? 'selected' : '' }} data-kr="{{ $val['kr'] }}" data-en="{{ $val['en'] }}">{{ $val['kr'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group form-group-text mt-10">
                        <span class="text">국문</span>
                        <input type="text" name="sosok_kr" id="sosok_kr" value="{{ $user->sosok_kr ?? '' }}" class="form-item" readonly>
                    </div>
                    <div class="form-group form-group-text mt-10">
                        <span class="text">영문</span>
                        <input type="text" name="sosok_en" id="sosok_en" value="{{ $user->sosok_en ?? '' }}" class="form-item" readonly>
                    </div>
                </div>
            </li>

            <li>
                <div class="form-tit"><strong class="required">*</strong> Mobile</div>
                <div class="form-con">
                    <div class="form-group form-group-text n2">
                        <div class="text-wrap">
                            <p>+ Country Code</p>
                            <input type="text" name="cnum" id="cnum" value="82" class="form-item" readonly>
                        </div>
                        <span class="text">-</span>
                        <div class="text-wrap">
                            <p>Mobile Number</p>
                            <input type="text" name="mobile" id="mobile" value="{{ $user->mobile ?? '' }}" class="form-item" onlyNumber maxlength="12">
                        </div>
                    </div>
                </div>
            </li>
        </ul>
    </div>

    @if( CheckUrl() !== 'admin')
    <div class="sub-tit-wrap">
        <h3 class="sub-tit font-sebang">Preventing Automation Program Entry</h3>
    </div>
    <div class="write-wrap">
        <ul>
            <li>
                <div class="form-con">
                    @include('components.captcha')
                    <p class="help-text text-blue mt-10">
                        * For information security, you can register as a member after entering the text written below.
                    </p>
                </div>
            </li>
        </ul>
    </div>
    @endif

</fieldset>

@section('reg-script')
    <script>
        //아이디체크
        $(document).on('keyup', 'input[name=user_id]', function() {
            $(this).data('chk', 'N');
        });

        $(document).on('click', '#uid_chk', function() {
            const user_id = $('input[name=user_id]').val();

            let obj = {
                'case': true,
                'focus': 'input[name=user_id]'
            };
            if(isEmpty(user_id)) {
                obj.msg = 'Please enter ID.';
                return;
            }
            callAjax(dataUrl, {
                'case': 'uid-check',
                'user_id': user_id,
            });
        });

        $(document).on('click', "input[name='license_yn']", function() {
            if ( $("input[name='license_yn']").is(":checked") ) {
                $("#license_number").val('');
                $("#license_number").prop('disabled',true);
            }else{
                $("#license_number").prop('disabled',false);
            }
        });

        //면허번호체크
        $(document).on('keyup', 'input[name=license_number]', function() {
            $(this).data('chk', 'N');
        });

        $(document).on('click', '#license_chk', function() {
            const license_number = $('input[name=license_number]').val();
            const _user_sid = $("#register-frm").data("sid");
            let obj = {
                'case': true,
                'focus': 'input[name=license_number]'
            };
            if(isEmpty(license_number)) {
                alert('Please enter license_number.');
                return;
            }
            callAjax(dataUrl, {
                'case': 'license-check',
                'license_number': license_number,
                'user_sid': _user_sid,
            });
        });

        $(document).on('change', "[name='sosok']", function() {
            // 1. 현재 선택된 'option' 태그를 찾습니다.
            const selectedOption = $(this).find('option:selected');

            // 2. 선택된 옵션에서 데이터를 가져옵니다.
            const _sosok_kr = selectedOption.data('kr') || '';
            const _sosok_en = selectedOption.data('en') || '';

            $("[name='sosok_kr']").val(_sosok_kr);
            $("[name='sosok_en']").val(_sosok_en);

            if ( $("[name='sosok']").val() == '1' ) {
                $("[name='sosok_kr']").prop('readonly',false);
                $("[name='sosok_en']").prop('readonly',false);
            }else{
                $("[name='sosok_kr']").prop('readonly',true);
                $("[name='sosok_en']").prop('readonly',true);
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
            @if( empty($user) )
            if (isEmpty($("input[name='user_id']").val())) {
                alert('Please enter ID.');
                $("input[name='user_id']").focus();
                return false;
            }
            if ( $("input[name='user_id']").data('chk') == 'N' ) {
                alert('Please check ID.');
                $("input[name='user_id']").focus();
                return false;
            }

            @endif

            if (isEmpty($("#password").val())) {
                alert('Please enter Password.');
                $("#password").focus();
                return false;
            }

            if (isEmpty($("#repassword").val())) {
                alert('Please enter Verify Password.');
                $("#repassword").focus();
                return false;
            }
            if ( $("#password").val() != $("#repassword").val()) {
                alert('Please enter the same password you entered.');
                $("#repassword").focus();
                return false;
            }

            if (isEmpty($("#name_kr").val())) {
                alert('Please enter Name');
                $("#name_kr").focus();
                return false;
            }
            if (isEmpty($("#first_name").val())) {
                alert('Please enter First Name.');
                $("#first_name").focus();
                return false;
            }
            if (isEmpty($("#last_name").val())) {
                alert('Please enter Last Name.');
                $("#last_name").focus();
                return false;
            }
            if (isEmpty($("#birthday").val())) {
                alert('Please enter Birthday.');
                $("#birthday").focus();
                return false;
            }
            if (isEmpty($("#birthday").val())) {
                alert('Please enter Birthday.');
                $("#birthday").focus();
                return false;
            }

            if ( $("[name='license_yn']").is(":checked") == false) {
                if (isEmpty($("#license_number").val())) {
                    alert('Please enter license number.');
                    $("#license_number").focus();
                    return false;
                }

                if ( $("input[name='license_number']").data('chk') == 'N' ) {
                    alert('Please check license number.');
                    $("input[name='license_number']").focus();
                    return false;
                }
            }


            if ($("[name='gubun']:checked").length < 1) {
                alert('구분을 선택해 주세요.');
                $("[name='gubun']").focus();
                return false;
            }

            if (isEmpty($("#sosok").val())) {
                alert('Please enter Office.');
                $("#sosok").focus();
                return false;
            }else{
                if ( $("#sosok").val() == '1') {
                    if (isEmpty($("#sosok_kr").val())) {
                        alert('Please enter Office.');
                        $("#sosok_kr").focus();
                        return false;
                    }
                    if (isEmpty($("#sosok_en").val())) {
                        alert('Please enter Office.');
                        $("#sosok_en").focus();
                        return false;
                    }
                }
            }

            if (isEmpty($("#mobile").val())) {
                alert('Please enter Mobile.');
                $("#mobile").focus();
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