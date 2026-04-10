@extends('admin.layouts.admin-layout')

@section('addStyle')
    <style>
    </style>
@endsection

@section('contents')
    <section id="container" class="inner-layer">
        <div class="sub-contents">

            <h2>{{ $workshop->subject ?? '' }} - 사전등록접수 list</h2>

            <div class="sub-tab-wrap">
                <ul class="sub-tab-menu cf">
                    <li class="{{ request()->case == '' ? 'on' : '' }}">
                        <a href="{{ route('registration') }}">All Regsitration</a>
                    </li>
                    <li class="{{ request()->case == 'domestic' ? 'on' : '' }}">
                        <a href="{{ route('registration', ['case' => 'domestic']) }}">Korean</a>
                    </li>
                    <li class="{{ request()->case == 'overseas' ? 'on' : '' }}">
                        <a href="{{ route('registration', ['case' => 'overseas']) }}">Overseas</a>
                    </li>
                    <li class="{{ request()->case == 'elimination' ? 'on' : '' }}">
                        <a href="{{ route('registration', ['case' => 'elimination']) }}">Cancle List</a>
                    </li>
                    <li class="{{ request()->case == 'refund' ? 'on' : '' }}">
                        <a href="{{ route('registration', ['case' => 'refund']) }}">환불신청 List</a>
                    </li>
                </ul>
            </div>

            <div class="table-wrap mb-40">
                <table class="cst-table">
                    <colgroup>
                        <col style="width: 10%;">
                        <col style="width: 40%;">
                        <col style="width: 10%;">
                        <col style="width: 40%;">
                    </colgroup>

                    <tbody>
                    <tr>
                        <th><div class="form-tit"><strong class="required">*</strong> Pre 접수 기간</div></th>
                        <td>
                            <div class="form-con">
                                <div class="form-group form-group-text n3">
                                    <input type="text" name="sdate1"  id="sdate1" class="form-item" value="{{ $registrationSetting->sdate1 ?? '' }}" readonly datetimepicker data-field="sdate1">

                                    <span class="text eDate-display" style="display: inline;">~</span>

                                    <input type="text" name="edate1" id="edate1" class="form-item" value="{{ $registrationSetting->edate1 ?? '' }}" readonly datetimepicker data-field="edate1">

                                    <a href="javascript:void(0);" class="btn btn-small color-type10 reset1" style="margin-top:2px" data-type="1">Reset</a>
                                </div>
                            </div>
                        </td>
                        <th><div class="form-tit">Onsite 접수 기간</div></th>
                        <td>
                            <div class="form-con">
                                <div class="form-group form-group-text n3">
                                    <input type="text" name="sdate2" id="sdate2" class="form-item" value="{{ $registrationSetting->sdate2 ?? '' }}" readonly datetimepicker data-field="sdate2">

                                    <span class="text eDate-display" style="display: inline;">~</span>

                                    <input type="text" name="edate2" id="edate2" class="form-item" value="{{ $registrationSetting->edate2 ?? '' }}" readonly datetimepicker data-field="edate2">

                                    <a href="javascript:void(0);" class="btn btn-small color-type10 reset2" style="margin-top:2px" data-type="2">Reset</a>
                                </div>
                            </div>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>

            <form id="searchF" name="searchF" action="{{ route('registration', ['work_code'=>request()->work_code, 'case' => request()->case]) }}" class="sch-form-wrap">
                <fieldset>
                    <legend class="hide">검색</legend>
                    <div class="table-wrap">
                        <table class="cst-table">
                            <colgroup>
                                <col style="width: 20%;">
                                <col style="width: 30%;">
                                <col style="width: 20%;">
                                <col style="width: 30%;">
                            </colgroup>

                            <tbody>
                            <tr>
                                <th scope="row">Country</th>
                                <td class="text-left">
                                    <select name="country" class="form-item">
                                        <option value="">ALL</option>
                                        @foreach($userConfig['country'] as $key => $val)
                                            <option value="{{ $key }}" {{ (request()->country ?? '') == $key ? 'selected' : '' }}>{{ $val['cn'] }}</option>
                                        @endforeach
                                    </select>
                                </td>

                                <th scope="row">E-Mail(ID)</th>
                                <td class="text-left">
                                    <input type="text" name="user_id" value="{{ request()->user_id ?? '' }}" class="form-item">
                                </td>
                            </tr>

                            <tr>
                                <th scope="row">접수번호</th>
                                <td class="text-left">
                                    <input type="text" name="reg_num" id="reg_num" value="{{ request()->reg_num ?? '' }}" class="form-item">
                                </td>

                                <th scope="row">이름</th>
                                <td class="text-left">
                                    <input type="text" name="name_kr" value="{{ request()->name_kr ?? '' }}" class="form-item">
                                </td>
                            </tr>

                            <tr>
                                <th scope="row">Category</th>
                                <td class="text-left">
                                    <select name="category" class="form-item">
                                        <option value="">ALL</option>
                                        @foreach($registrationConfig['admin_category'] as $key => $val)
                                            <option value="{{ $key }}" {{ (request()->category ?? '') == $key ? 'selected' : '' }}>{{ $val }}</option>
                                        @endforeach
                                    </select>
                                </td>

                                <th scope="row">결제 방법</th>
                                <td class="text-left">
                                    <select name="pay_method" class="form-item">
                                        <option value="">ALL</option>
                                        @foreach($registrationConfig['pay_method'] as $key => $val)
                                            <option value="{{ $key }}" {{ (request()->pay_method ?? '') == $key ? 'selected' : '' }}>{{ $val }}</option>
                                        @endforeach
                                    </select>
                                </td>
                            </tr>

                            <tr>
                                <th scope="row">결제상태</th>
                                <td class="text-left">
                                    <select name="pay_status" class="form-item">
                                        <option value="">ALL</option>
                                        @foreach($registrationConfig['pay_status'] as $key => $val)
                                            <option value="{{ $key }}" {{ (request()->pay_status ?? '') == $key ? 'selected' : '' }}>{{ $val }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <th scope="row">초록제출여부</th>
                                <td class="text-left">
                                    <select name="absRegist" class="form-item">
                                        <option value="">ALL</option>
                                        <option value="Y" {{ (request()->absRegist ?? '') == 'Y' ? 'selected' : '' }}>O</option>
                                        <option value="N" {{ (request()->absRegist ?? '') == 'N' ? 'selected' : '' }}>X</option>
                                    </select>
                                </td>

                            </tr>


                            </tbody>
                        </table>
                    </div>

                    <input type="hidden" name="li_page" value="{{ $li_page }}" readonly>

                    <div class="btn-wrap text-center">
                        <button type="submit" class="btn btn-type1 color-type17">검색</button>
                        <a href="{{ route('registration', ['case' => request()->case]) }}" class="btn btn-type1 color-type18">검색 초기화</a>
                        <a href="{{ route('registration.excel', request()->except(['page']) + ['case' => request()->case]) }}" class="btn btn-type1 color-type19">엑셀 백업</a>


                    </div>
                </fieldset>
            </form>

            <div class="table-wrap mb-50 ">
                <table class="cst-table abs-info-table">
                    <colgroup>
                        <col style="width: 20%;">
                        <col style="width: 80%;">
                    </colgroup>

                    <thead>

                    <tr>
                        <th colspan="2">
                            <div style="display: flex; justify-content: space-between; align-items: center; width: 100%; padding: 0 580px;">
                                <span>통계현황</span>
                                <a href="javascript:;" class="btn btn-small color-type1 trigger">열기</a>
                            </div>
                        </th>
                    </tr>

                    </thead>

                    <tbody class="toggleArea" style="display: none;">
                    <tr>
                        <td>접수현황</td>
                        <td style="text-align: left;">
                            @foreach($registrationConfig['complete'] as $key => $val)
                                <a href="{{ route('registration',['complete'=>$key]) }}">{{ $val }} : {{ $completeCnt[$key] ?? 0 }}건</a> @unless($loop->last) | @endunless
                            @endforeach
                        </td>
                    </tr>

                    <tr>
                        <td>결제통계</td>
                        <td style="text-align: left;">
                            국내 : KRW {{ $domestic_price ? number_format($domestic_price) : 0 }} |
                            국외 : USD {{ $overseas_price ? number_format($overseas_price) : 0 }}
                        </td>
                    </tr>

                    <tr>
                        <td>결제상태</td>
                        <td style="text-align: left;">
                            @foreach($registrationConfig['pay_status'] as $key => $val)
                                <a href="{{ route('registration',['pay_status'=>$key]) }}">{{ $val }} : {{ $payStatusCnt[$key] ?? 0 }}건</a> @unless($loop->last) | @endunless
                            @endforeach
                        </td>
                    </tr>

                    <tr>
                        <td>결제방법</td>
                        <td style="text-align: left;">
                            @foreach($registrationConfig['pay_method'] as $key => $val)
                                <a href="{{ route('registration',['pay_method'=>$key]) }}">{{ $val }} : {{ $payMethodCnt[$key] ?? 0 }}건</a> @unless($loop->last) | @endunless
                            @endforeach
                        </td>
                    </tr>

                    <tr>
                        <td>Category</td>
                        <td style="text-align: left; line-height: 1.8;">
                            {{-- [국내] 영역 --}}
                            <div>
                                <strong>[국내]</strong><br>
                                @php
                                    $domesticKeys = ['G', 'A', 'B', 'C', 'D', 'E', 'F'];
                                    $domesticItems = array_intersect_key($registrationConfig['admin_category'], array_flip($domesticKeys));
                                @endphp
                                @foreach($domesticItems as $key => $val)
                                    <a href="{{ route('registration',['category'=>$key]) }}" style="color: inherit;">
                                        {{ $val }} : <span style="font-weight: bold;">{{ $categoryCnt[$key] ?? 0 }}</span>건
                                    </a>
                                    @if(!$loop->last) | @endif
{{--                                    @if($loop->iteration % 5 === 0) <br> @endif --}}{{-- 5개마다 줄바꿈 --}}
                                @endforeach
                            </div>

                            <hr style="margin: 10px 0; border: 0; border-top: 1px">

                            {{-- [국외] 영역 --}}
                            <div>
                                <strong>[국외]</strong><br>
                                @php
                                    $overseasKeys = ['O', 'P', 'Q'];
                                    $overseasItems = array_intersect_key($registrationConfig['admin_category'], array_flip($overseasKeys));
                                @endphp
                                @foreach($overseasItems as $key => $val)
                                    <a href="{{ route('registration',['category'=>$key]) }}" style="color: inherit;">
                                        {{ $val }} : <span style="font-weight: bold;">{{ $categoryCnt[$key] ?? 0 }}</span>건
                                    </a>
                                    @if(!$loop->last) | @endif
                                @endforeach
                            </div>
                        </td>
                    </tr>


                    </tbody>
                </table>
            </div>

            <div class="list-contop text-right cf">
            <span class="cnt full-left">
                [총 <strong>{{ number_format($list->total()) }}</strong>명]
            </span>

                @include('admin.layouts.include.li_page')
            </div>

            @switch(request()->case)
                @case('elimination' /* 삭제 회원 */)
                    @include('admin.registration.include.elimination-list')
                    @break

                @default
                    @include('admin.registration.include.default-list')
                    @break
            @endswitch

            {{ $list->links('pagination::custom') }}
        </div>
    </section>
@endsection

@section('addScript')
    <script>
        const dataUrl = '{{ route('registration.data') }}';

        const getPK = (_this) => {
            return $(_this).closest('tr').data('sid');
        }

        $(document).on('click', '.reset1 , .reset2', function () {
            var type = $(this).data('type');

            if (confirm('초기화 하시겠습니까?')) {
                callAjax(dataUrl, {
                    'case': 'registration-reset',
                    'type': type,
                });
            }
        });

        $(document).on('change', '#sdate1, #edate1, #sdate2, #edate2', function () {
            const target = $(this).closest('.form-con').find('input[type=text]');

            target.removeAttr('disabled');
            target.attr('readonly', true);

            callAjax(dataUrl, {
                'case': 'time-save',
                'field': $(this).data('field'),
                'value': $(this).val(),
            });
        });

        $(document).on('click', '.reset', function () {
            const _field = $(this).data('field');
            const $input = document.querySelector(`#${_field}`);
            $input._flatpickr.clear();
            $(`#${_field}`).val('');
        });

        $(document).on('click', '.trigger', function(){
            const _isVisible = $(".toggleArea").is(":visible");
            if(_isVisible === true){
                $(".toggleArea").hide();
                $(this).text('열기');
            }else{
                $(".toggleArea").show();
                $(this).text('닫기');
            }
        });

        $(document).on('change', '.db-change', function () {
            callAjax(dataUrl, {
                'case': 'db-change',
                'sid': getPK(this),
                'field': $(this).data('field'),
                'value': $(this).val(),
            });
        });

    </script>

    @yield('regScript')
@endsection
