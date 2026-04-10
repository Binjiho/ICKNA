<fieldset>
    <legend class="hide">Sign-Up</legend>
    <div class="sub-tit-wrap">
        <h3 class="sub-tit font-sebang">Personal Information</h3>
    </div>
    <div class="write-wrap">
        <ul>
            @if( CheckUrl() === 'admin' || request()->routeIs('mypage*') )
                <li>
                    <input type="hidden" name="country" value="{{ $user->country }}" readonly>
                    <div class="form-tit"><strong class="required">*</strong> Country</div>
                    <div class="form-con">
                        {{ $userConfig['country'][$user->country ?? '']['cn'] ?? '' }}
                    </div>
                </li>
                <li>
                    <div class="form-tit"><strong class="required">*</strong> ID (Email)</div>
                    <div class="form-con">
                        {{ $user->user_id ?? '' }}
                    </div>
                </li>
            @else
                <li>
                    <div class="form-tit"><strong class="required">*</strong> Country</div>
                    <div class="form-con">
                        <select name="country" class="form-item">
                            <option value="">Select</option>
                            @foreach($userConfig['country'] as $key => $val)
                                <option value="{{ $key }}" {{ ($user->country ?? '') == $key ? 'selected' : '' }} data-cnum="{{ $val['cnum'] }}" >{{ $val['cn'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </li>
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


                <li>
                    <div class="form-tit"><strong class="required">*</strong> Password</div>
                    <div class="form-con">
                        <input type="password" name="password" id="password" class="form-item" maxlength="16">
                        <p class="help-text text-blue mt-10">
                            ※ Password must be 6-16 characters and include both numbers and letters.
                        </p>
                    </div>
                </li>
                <li>
                    <div class="form-tit"><strong class="required">*</strong> Verify Password</div>
                    <div class="form-con">
                        <input type="password" name="repassword" id="repassword" class="form-item" maxlength="16">
                        <p class="help-text text-blue mt-10">
                            ※ Please repeat your password for verification.
                        </p>
                    </div>
                </li>
            @endif

            <li>
                <div class="form-tit"><strong class="required">*</strong> Name</div>
                <div class="form-con">
                    <div class="form-group n2">
                        <input type="text" name="first_name" id="first_name" value="{{ $user->first_name ?? '' }}" class="form-item" placeholder="First Name" enname>
                        <input type="text" name="last_name" id="last_name" value="{{ $user->last_name ?? '' }}" class="form-item" placeholder="Last Name" enname>
                    </div>
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> Title</div>
                <div class="form-con">
                    <div class="radio-wrap cst">
                        @foreach($userConfig['title'] as $key => $val)
                            <label for="title_{{ $key }}" class="radio-group">
                                <input type="radio" name="title" id="title_{{ $key }}" value="{{ $key }}" {{ ($user->title ?? '') == $key ? 'checked' : '' }}>{{ $val }}
                            </label>
                        @endforeach

                        <input type="text" name="title_etc" id="title_etc" value="{{ $user->title_etc ?? '' }}" class="form-item" {{ ($user->title ?? '') == 'Z' ? '' : 'disabled' }}>
                    </div>
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> Department</div>
                <div class="form-con">
                    <input type="text" name="department" id="department" value="{{ $user->department ?? '' }}" class="form-item">
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> Affiliation</div>
                <div class="form-con">
                    <input type="text" name="affiliation" id="affiliation" value="{{ $user->affiliation ?? '' }}" class="form-item">
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> Mobile</div>
                <div class="form-con">
                    <div class="form-group form-group-text n2">
                        <div class="text-wrap">
                            <p>+ Country Code</p>
                            <input type="text" name="cnum" id="cnum" value="{{ $userConfig['country'][$user->country ?? '']['cnum'] ?? '' }}" class="form-item" readonly>
                        </div>
                        <span class="text">-</span>
                        <div class="text-wrap">
                            <p>Mobile Number</p>
                            <input type="text" name="mobile" id="mobile" value="{{ $user->mobile ?? '' }}" class="form-item" onlyNumber maxlength="20">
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
                'focus': 'input[name=uid]'
            };
            if(isEmpty(user_id)) {
                obj.msg = '아이디를 입력해주세요.';
                return;
            }
            callAjax(dataUrl, {
                'case': 'uid-check',
                'user_id': user_id,
            });
        });

        $(document).on('change', "[name='country']", function() {
            const selectedOption = $(this).find('option:selected');
            const _cnum = selectedOption.data('cnum') || '';
            $("#cnum").val(_cnum);
        });

        $(document).on('click', "input[name='title']", function() {
            if ( $(this).val() == 'Z' ) {
                $("#title_etc").prop('disabled',false);
            }else{
                $("#title_etc").val('');
                $("#title_etc").prop('disabled',true);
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

            if ( isEmpty( $("[name='country']").val()) ) {
                alert('Please select your country.');
                $("[name='country']").focus();
                return false;
            }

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

            if (isEmpty($("#password").val())) {
                alert('Please enter Password.');
                $("#password").focus();
                return false;
            }
            if ($("#password").val().length < 6 || $("#password").val().length > 16) {
                alert('Password must be between 6 and 16 characters.');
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

            @endif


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
            if ($("[name='title']:checked").length < 1) {
                alert('Please choose Title.');
                $("[name='title']").focus();
                return false;
            }
            if ( $("[name='title']:checked").val() == 'Z') {
                if (isEmpty($("#title_etc").val())) {
                    alert('Please enter title Other.');
                    $("#title_etc").focus();
                    return false;
                }
            }
            if (isEmpty($("#department").val())) {
                alert('Please enter Department.');
                $("#department").focus();
                return false;
            }
            if (isEmpty($("#affiliation").val())) {
                alert('Please enter Affiliation.');
                $("#affiliation").focus();
                return false;
            }
            if (isEmpty($("#cnum").val())) {
                alert('Please select country.');
                $("#cnum").focus();
                return false;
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