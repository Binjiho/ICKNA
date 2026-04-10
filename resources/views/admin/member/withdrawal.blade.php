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
                
                @include('admin.components.li_page')
                개씩 보기
            </div>

            <div class="table-wrap">
                <table class="cst-table list-table">
                    <caption class="hide">목록</caption>
                    <colgroup>
                        <col style="width: 4%;">
                        <col style="width: 5%;">
                        <col style="width: 6%;">
                        <col>

                        <col style="width: 5%;">
                        <col>
                        <col style="width: 7%;">
                        <col style="width: 6%;">
                        <col style="width: 6%;">

                        <col style="width: 5%;">
                        <col style="width: 4%;">
                        <col style="width: 4%;">
                        <col style="width: 5%;">
                        <col style="width: 5%;">
                    </colgroup>
                    <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Reg Num</th>
                        <th scope="col">Country</th>
                        <th scope="col">ID</th>

                        <th scope="col">Name <br>(Kor)</th>
                        <th scope="col">Organization <br>(Kor)</th>
                        <th scope="col">구분</th>
                        <th scope="col">Mobile Phone</th>
                        <th scope="col">Membership</th>

                        <th scope="col">Join Date</th>
                        <th scope="col">Reg</th>
                        <th scope="col">Abs</th>
                        <th scope="col">관리자</th>
                        <th scope="col">관리</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($list as $row)
                        <tr data-sid="{{ $row->sid }}">
                            <td>{{ $row->seq }}</td>
                            <td>
                                {{ $row->reg_num ?? '' }}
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
                            <td>X</td>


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
                                <a href="javascript:void(0);" class="btn-admin restore">
                                    <img src="/assets_admin/image/restore.png" alt="복원" style="width: 27px; height: 27px;">
                                </a>

                                <a href="javascript:void(0);" class="btn-admin btn-del force-delete">
                                    <img src="/assets_admin/image/ic_del.png" alt="삭제">
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="14">등록된 회원이 없습니다.</td>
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
        $(document).on('click', '.restore', function () {
            if (confirm('복원 하시겠습니까?')) {
                callAjax(dataUrl, {
                    'case': 'user-restore',
                    'sid': getPK(this),
                });
            }
        });

        $(document).on('click', '.force-delete', function () {
            if (confirm('회원정보가 완전히 삭제됩니다.\n삭제 하시겠습니까?')) {
                callAjax(dataUrl, {
                    'case': 'user-forceDelete',
                    'sid': getPK(this),
                });
            }
        });
    </script>
@endsection

