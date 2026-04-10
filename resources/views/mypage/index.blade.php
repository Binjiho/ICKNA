@extends('layouts.web-layout')

@section('addStyle')
@endsection

@section('contents')
    <article class="sub-contents">
        <div class="page-tit-wrap inner-layer">
            <h3 class="page-tit font-sebang">Personal Information</h3>
        </div>
        <div class="sub-conbox inner-layer">
            <div class="bg-box bg-orange text-center">
                <p class="tit">Welcome <strong class="text-skyblue">{{ $user->first_name ?? '' }} {{ $user->last_name ?? '' }}</strong></p>
            </div>
            <div class="sub-tit-wrap">
                <h4 class="sub-tit font-sebang">Personal Information</h4>
            </div>

            @if( ($user->country ?? '')  == 'KR' )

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
                            <div class="form-tit"><strong class="required">*</strong> 소속 (국문)</div>
                            <div class="form-con">
                                {{ $user['sosok_kr'] ?? '' }}
                            </div>
                        </li>
                        <li>
                            <div class="form-tit"><strong class="required">*</strong> 소속 (영문)</div>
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
            @else
                <div class="write-wrap">
                    <ul>
                        <li>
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
                        <li>
                            <div class="form-tit"><strong class="required">*</strong> Name</div>
                            <div class="form-con">
                                {{ $user->first_name ?? '' }} {{ $user->last_name ?? '' }}
                            </div>
                        </li>
                        <li>
                            <div class="form-tit"><strong class="required">*</strong> Title</div>
                            <div class="form-con">
                                {{ $userConfig['title'][$user->title ?? ''] ?? '' }}
                                @if( ($user->title ?? '') == 'Z')
                                    {{ $user->title_etc ?? '' }}
                                @endif
                            </div>
                        </li>
                        <li>
                            <div class="form-tit"><strong class="required">*</strong> Department</div>
                            <div class="form-con">
                                {{ $user->department ?? '' }}
                            </div>
                        </li>
                        <li>
                            <div class="form-tit"><strong class="required">*</strong> Affiliation</div>
                            <div class="form-con">
                                {{ $user->affiliation ?? '' }}
                            </div>
                        </li>
                        <li>
                            <div class="form-tit"><strong class="required">*</strong> Mobile</div>
                            <div class="form-con">
                                +{{ $userConfig['country'][$user->country ?? '']['cnum'] ?? '' }} {{ $user->mobile ?? '' }}
                            </div>
                        </li>
                    </ul>
                </div>
            @endif

            <div class="btn-wrap text-center">
                <a href="{{ route('mypage.modify') }}" class="btn btn-type1 color-type1">Modify</a>
            </div>
        </div>
    </article>
@endsection

@section('addScript')

@endsection
