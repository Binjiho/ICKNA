@php
    $routeName = request()->route()->getName()
@endphp

@extends('admin.layouts.admin-layout')

@section('addStyle')
@endsection

@section('contents')
    <section id="container" class="inner-layer">
        <div class="sub-contents">
            @include('admin.member.include.sub-tab-wrap', ['routeName' => $routeName])

            @include('admin.member.include.sch-form-wrap', ['routeName' => $routeName])

            <div class="list-contop text-right cf">
                <span class="cnt full-left">
                    [총 <strong>{{ $list->total() }}</strong>명]
                </span>

                <a href="javascript:void(0);" class="btn btn-type1 color-type20" id="exptionReset">
                    기간 외 등록 일괄 초기화
                </a>
                <a href="javascript:void(0);" class="btn btn-type1 color-type20" id="exptionDate">
                    기간 외 등록관리 설정
                </a>

                @include('admin.components.li_page')
                개씩 보기
            </div>

            <div class="table-wrap">
                <table class="cst-table list-table">
                    <caption class="hide">목록</caption>
                    <colgroup>
                        <col style="width: 3%;">
                        <col style="width: 3%;">
                        <col style="width: 5%;">
                        <col style="width: 8%;">
                        <col style="width: 8%;">

                        <col style="width: 8%;">
                        <col style="width: 8%;">
                        <col style="width: 8%;">
                        <col style="width: 8%;">
                        <col style="width: 8%;">

                        <col style="width: 4%;">
                        <col style="width: 4%;">
                        <col style="width: 4%;">
                        <col style="width: 5%;">
                        <col style="width: 4%;">

                        <col style="width: 4%;">
                        <col style="width: 4%;">
                    </colgroup>
                    <thead>
                    <tr>
                        <th scope="col">
                            <div class="checkbox-wrap">
                                <div class="checkbox-group">
                                    <input type="checkbox" id="chk-all">
                                    <label for="chk-all"></label>
                                </div>
                            </div>
                        </th>
                        <th scope="col">No</th>
                        <th scope="col">Reg Num</th>
                        <th scope="col">Country</th>
                        <th scope="col">ID</th>
                        <th scope="col">Name <br>(Kor)</th>

                        <th scope="col">Organization <br>(Kor)</th>
                        <th scope="col">구분</th>
                        <th scope="col">Mobile Phone</th>
{{--                        <th scope="col">Membership</th>--}}

                        <th scope="col">Join Date</th>
                        <th scope="col">Reg</th>
                        <th scope="col">Abs</th>
                        <th scope="col">관리자</th>
                        <th scope="col">기간 외 <br>등록</th>

                        <th scope="col">LOGIN</th>
                        <th scope="col">비밀번호 <br>초기화</th>
                        <th scope="col">관리</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($list as $row)
                        <tr data-sid="{{ $row->sid }}">
                            <td>
                                <div class="checkbox-wrap">
                                    <div class="checkbox-group">
                                        <input type="checkbox" class="chk-user" id="chk-user-{{ $row->sid }}" value="{{ $row->sid }}">
                                        <label for="chk-user-{{ $row->sid }}"></label>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $row->seq }}</td>
                            <td>
                                <a href="{{ route('member.modify', ['sid' => $row->sid]) }}" class="call-popup" data-width="900" data-height="1200" style="color: #5a5ad7;">
                                    {{ $row->reg_num ?? '' }}
                                </a>
                            </td>
                            <td>
                                @if($row->kind == 'domestic')
                                    Korea, Republic of
                                @else
                                    {{ $userConfig['country'][$row->country ?? '']['cn'] ?? '' }}
                                @endif
                            </td>
                            <td>{{ $row->user_id ?? '' }}</td>


                            <td>
                                {{ $row->first_name ?? '' }} {{ $row->last_name ?? '' }}
                                @if($row->kind == 'domestic')
                                    <br>({{ $row->name_kr ?? '' }})
                                @endif
                            </td>
                            <td>
                                @if($row->kind == 'domestic')
                                    {{ $row->sosok_kr ?? '' }}<br>({{ $row->sosok_en ?? '' }})
                                @else
                                    {{ $row->affiliation ?? '' }}
                                @endif
                            </td>
                            <td>
                                @if($row->kind == 'domestic')
                                    {{ $userConfig['gubun'][$row['gubun'] ?? ''] ?? '' }}
                                @else
                                    {{ $row->department ?? '' }}
                                @endif
                            </td>

                            @php
                                if($row->kind == 'domestic'){
                                    $cnum = '80';
                                }else{
                                    $cnum = $userConfig['country'][$row['country'] ?? '']['cnum'] ?? '';
                                }
                            @endphp

                            <td>{{ $cnum ?? '' }} {{ $row->mobile ?? '' }}</td>
{{--                            <td>X</td>--}}


                            <td>{{ $row->created_at }}</td>
                            <td>{{ $row->registrationExist() == true ? 'O':'X' }}</td>
                            <td>{{ $row->abstractsExist() == true ? 'O':'X' }}</td>
                            <td>
                                <div class="checkbox-wrap">
                                    <div class="checkbox-group">
                                        <input type="checkbox" class="isAdmin" id="is_admin_{{ $row->sid }}" {{ $row->is_admin == 'Y' ? 'checked' : '' }}>
                                        <label for="is_admin_{{ $row->sid }}"></label>
                                    </div>
                                </div>
                            </td>

                            <td>
                                ABS : {{ $row->myExceptionAbsDate() == true ? 'O':'X' }}<br>
                                REG : {{ $row->myExceptionRegDate() == true ? 'O':'X' }}<br>
                                <a href="{{ route('member.exception-date', ['case' => 'one', 'user_sid' => $row->sid]) }}" class="btn btn-small color-type17 call-popup" data-width="800" data-height="700" data-popup_name="exception-date">
                                    설정
                                </a>
                            </td>
                            <td>
                                <a href="javascript:void(0);" class="btn btn-small color-type5 user-login">로그인</a>
                            </td>
                            <td>
                                <a href="javascript:void(0);" class="btn btn-small color-type18 pw-reset">초기화</a>
                            </td>
                            <td>
                                <a href="{{ route('member.modify', ['sid' => $row->sid]) }}"
                                   class="btn-admin btn-modify call-popup" data-width="900" data-height="1200"
                                   data-popup_name="user_modify">
                                    <img src="/assets_admin/image/ic_modify.png" alt="수정">
                                </a>

                                <a href="javascript:void(0);" class="btn-admin btn-del">
                                    <img src="/assets_admin/image/ic_del.png" alt="삭제">
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="18">등록된 회원이 없습니다.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            {{ $list->links('pagination::custom') }}
        </div>
    </section>
@endsection

@section('addScript')
    @include('admin.member.include.member-script')

    <script>
        $(document).on('click', '.btn-del', function () {
            if (confirm('삭제 하시겠습니까?')) {
                callAjax(dataUrl, {
                    'case': 'user-delete',
                    'sid': getPK(this),
                });
            }
        });
    </script>
@endsection
