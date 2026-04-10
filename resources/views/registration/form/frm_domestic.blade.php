<style>
    /* 비활성화된 행 스타일 */
    .cate-row { transition: all 0.3s; }
    .cate-row.is-dim { opacity: 0.4; pointer-events: none; background: #f9f9f9; }
    .cate-row.is-dim input { cursor: not-allowed; }

    /* 활성화된 라벨 강조 (선택 사항) */
    .cate-row:not(.is-dim) th { color: #005aff; }
</style>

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
                {{ !empty($reg->sid) ? ($reg->user->sosok_en ?? '') : (thisUser()->sosok_en ?? '') }}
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
                {{ !empty($reg->sid) ? ($reg->user->license_number ?? '') : (thisUser()->license_number ?? '') }}
            </div>
        </li>
        @endif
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
        <h3 class="sub-tit">대한신경과학회 회원 여부 확인</h3>
        <a href="https://renew.neuro.or.kr/kr/auth/forget-id" target="_blank" class="btn btn-type2 color-type6">아이디 찾기 <span class="arrow"><img src="/assets/image/sub/ic_btn_arr.png" alt=""></span></a>
    </div>
    <ul class="write-wrap">
        <li>
            <div class="form-tit">신경과학회 아이디</div>
            <div class="form-con">
                <div class="form-group has-btn">
                    <input type="text" name="neuro_id" id="neuro_id" value="{{ $reg->neuro_id ?? '' }}" class="form-item" {{ ($reg->user_chk ?? '') == 'N' ? 'disabled' : '' }}>
                    <a href="javascript:;" class="btn btn-small color-type1 neuro-search">검색</a>
                </div>
                <div class="checkbox-wrap cst mt-10">
                    <label for="user_chk" class="checkbox-group">
                        <input type="checkbox" name="user_chk" id="user_chk" value="N" {{ ($reg->user_chk ?? '') == 'N' ? 'checked' : '' }}> 회원이 아닙니다.
                    </label>
                </div>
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
            @if(checkUrl() == 'admin')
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
                    @endphp
                    <tr class="cate-row ">
                        <th><strong>{{ $val }}</strong></th>
                        <td>
                            <div class="radio-wrap cst text-center">
                                <label for="category_{{ $key }}" class="radio-group">
                                    <input type="radio" name="category" id="category_{{ $key }}" value="{{ $key }}" data-price="{{ $price ?? 0 }}" {{ ($reg->category ?? '') == $key ? 'checked' : '' }}>
                                    {{ $price_text ?? '' }}
                                </label>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            @else
                <tbody>
                @foreach($registrationConfig['category'][$price_unit] as $key => $val)
                    @php
                        $price = $registrationConfig['price'][$price_unit][$key][$round] ?? 0;
                        $price_text = $registrationConfig['price_unit'][$price_unit];
                        $price_text .= ' '.number_format($price);
                        if($price < 1){
                            $price_text = "Waved";
                        }

                        // 1. 회원/비회원 전용 구분
                        $member_cates = $registrationConfig['member_category'] ?? [];
                        $is_cate_member = in_array($key, $member_cates); // 이 카테고리가 회원용인가?
                        $is_user_member = ($reg->user_chk ?? '') == 'Y'; // 현재 유저가 회원인가?

                        // 2. 비활성화 로직 (disabled)
                        // - 회원이 아닌데 회원 카테고리인 경우
                        // - 회원인데 비회원 카테고리인 경우
                        $is_disabled = ($is_user_member !== $is_cate_member);

                        // 3. 수정 모드 예외 처리
                        // 만약 수정 중인데 이미 이 카테고리가 선택되어 있다면, 자격과 상관없이 일단 활성화 (기존 데이터 보존)
                        if (!empty($reg->sid) && ($reg->category ?? '') == $key) {
                            $is_disabled = false;
                        }

                        // 4. 클래스 설정
                        $cate_class = $is_cate_member ? 'cate-member' : 'cate-non';
                        $dim_class = $is_disabled ? 'is-dim' : ''; // 비활성화 대상만 흐리게 처리
                    @endphp
                    <tr class="cate-row {{ $cate_class }} {{ $dim_class }}">
                        <th><strong>{{ $val }}</strong></th>
                        <td>
                            <div class="radio-wrap cst text-center">
                                <label for="category_{{ $key }}" class="radio-group">
                                    <input type="radio"
                                           name="category"
                                           id="category_{{ $key }}"
                                           value="{{ $key }}"
                                           data-price="{{ $price ?? 0 }}"
                                            {{ ($reg->category ?? '') == $key ? 'checked' : '' }}
                                            {{ $is_disabled ? 'disabled' : '' }}> {{-- 자격 안되면 클릭 막기 --}}
                                    {{ $price_text ?? '' }}
                                </label>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            @endif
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
            $("#tot_price").val(_cate_price);
            // $("#tot_price_text").html(_cate_price.toLocaleString());
        }

        function toggleCateStatus(type) {
            // 일단 모든 카테고리 초기화 (끄기)
            $(".cate-row").addClass("is-dim").find("input").prop("disabled", true).prop("checked", false);

            if (type === 'non-member') {
                // 비회원용(cate-non) 활성화
                $(".cate-non").removeClass("is-dim").find("input").prop("disabled", false);
            } else if (type === 'member') {
                // 회원용(cate-member) 활성화
                $(".cate-member").removeClass("is-dim").find("input").prop("disabled", false);
            }
            // 가격 초기화
            setTotalPrice();
        }

        $(document).on('click', "[name='user_chk']", function () {
            const _checked = $(this).is(":checked");

            if(_checked){
                $("#neuro_id").val('');
                $("#neuro_id").prop("disabled",true);
                toggleCateStatus('non-member'); // 비회원 단가 오픈
            }else{
                $("#neuro_id").prop("disabled",false);
                toggleCateStatus('reset'); // 비회원 단가 오픈
            }
        });

        // 2. 회원 검색 버튼 클릭 시
        $(document).on('click', ".neuro-search", function() {
            const _neuro_id = $("#neuro_id").val();

            if( isEmpty(_neuro_id)){
                alert("신경과학회 아이디를 입력해주세요.");
                return false;
            }

            let ajaxData = {
                'case': 'neuro-search',
                'neuro_id': _neuro_id,
            };

            callbackAjax(dataUrl, ajaxData, function(data, error) {
                if (data) {
                    if (data.result['res'] == 'NOT' || data.result['res'] == 'ALR') {
                        alert(data.result['msg']);
                        return false;
                    }else{
                        // 인증 성공 시 아래 함수 실행
                        alert(data.result['msg']);
                        $("#neuro_id").prop("readonly", true); // 아이디 입력란은 더 이상 수정 불가능하도록 처리
                        $("#user_chk").prop("disabled", true); // 비회원 체크 해제
                        toggleCateStatus('member'); // 회원 단가 오픈
                    }
                }
            }, true);

        });

        $(document).on('click', "[name='category']", function () {
            setTotalPrice();
        });

        $(document).on('submit', form, function () {
            if ( !$("[name='category']").is(":checked") ) {
                alert('카테고리를 선택해주세요.');
                $("[name='category']").focus();
                return false;
            }

            const selected_cate = $("[name='category']:checked").val();
            const member_cates = ['G', 'A', 'B', 'C']; // 회원 전용 코드들
            const none_member_cates = ['D', 'E', 'F']; // 비회원 전용 코드들

            if ( $("[name='user_chk']").is(":checked")  ) {
                if ( member_cates.includes(selected_cate) ) {
                    alert('대한신경과학회 회원 여부를 체크 해주세요.');
                    $("[name='neuro_id']").focus();
                    return false;
                }
            }else{
                if ( none_member_cates.includes(selected_cate) ) {
                    alert('대한신경과학회 비회원만 신청 할 수 있습니다.');
                    $("[name='neuro_id']").focus();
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