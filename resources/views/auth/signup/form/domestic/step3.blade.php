<fieldset>
    <legend class="hide">Sign-Up</legend>
    <div class="sub-tit-wrap">
        <h4 class="sub-tit font-sebang">Personal Information</h4>
    </div>
    <div class="write-wrap">
        <ul>
            <li>
                <div class="form-tit"><strong class="required">*</strong> Country</div>
                <div class="form-con">
                    Korea, Republic of
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> ID (Email)</div>
                <div class="form-con">
                    {{ $user->user_id ?? '' }}
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> 성명 (국문)</div>
                <div class="form-con">
                    {{ $user->name_kr ?? '' }}
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> 성명 (영문)</div>
                <div class="form-con">
                    {{ $user->first_name ?? '' }} {{ $user->last_name ?? '' }}
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> 생년월일</div>
                <div class="form-con">
                    {{ $user->birthday ?? '' }}
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> 의사면허번호</div>
                <div class="form-con">
                    @if(($user->license_yn ?? '') == 'N')
                        면허번호 없음
                    @else
                        {{ $user->license_number ?? '' }}
                    @endif
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> 구분</div>
                <div class="form-con">
                    {{ $userConfig['gubun'][$user->gubun ?? ''] ?? '' }}
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> 소속(국문)</div>
                <div class="form-con">
                    {{ $user['sosok_kr'] ?? '' }}
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> 소속(영문)</div>
                <div class="form-con">
                    {{ $user['sosok_en'] ?? '' }}
                </div>
            </li>
            <li>
                <div class="form-tit"><strong class="required">*</strong> Mobile</div>
                <div class="form-con">
                    +82 {{ $user->mobile ?? '' }}
                </div>
            </li>
        </ul>
    </div>
</fieldset>