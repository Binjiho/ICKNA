@extends('admin.layouts.admin-layout')

@section('addStyle')
    <style>
    </style>
@endsection

@section('contents')
    <section id="container" class="inner-layer">
        <div class="sub-contents">

            <h2>{{ $workshop->subject ?? '' }} - 초록접수 list</h2>

            <div class="sub-tab-wrap">
                <ul class="sub-tab-menu cf">
                    <li class="{{ request()->case == '' ? 'on' : '' }}">
                        <a href="{{ route('abstracts') }}">All Abstract</a>
                    </li>
                    <li class="{{ request()->case == 'elimination' ? 'on' : '' }}">
                        <a href="{{ route('abstracts', ['case' => 'elimination']) }}">Cancle List</a>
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
                        <th><div class="form-tit"><strong class="required">*</strong> 1차 초록접수 기간</div></th>
                        <td>
                            <div class="form-con">
                                <div class="form-group form-group-text n3">
                                    <input type="text" name="sdate1"  id="sdate1" class="form-item" value="{{ $abstractSetting->sdate1 ?? '' }}" readonly datetimepicker data-field="sdate1">

                                    <span class="text eDate-display" style="display: inline;">~</span>

                                    <input type="text" name="edate1" id="edate1" class="form-item" value="{{ $abstractSetting->edate1 ?? '' }}" readonly datetimepicker data-field="edate1">

                                    <a href="javascript:void(0);" class="btn btn-small color-type10 reset1" style="margin-top:2px" data-type="1">Reset</a>
                                </div>
                            </div>
                        </td>
                        <th><div class="form-tit">2차 초록접수 기간</div></th>
                        <td>
                            <div class="form-con">
                                <div class="form-group form-group-text n3">
                                    <input type="text" name="sdate2" id="sdate2" class="form-item" value="{{ $abstractSetting->sdate2 ?? '' }}" readonly datetimepicker data-field="sdate2">

                                    <span class="text eDate-display" style="display: inline;">~</span>

                                    <input type="text" name="edate2" id="edate2" class="form-item" value="{{ $abstractSetting->edate2 ?? '' }}" readonly datetimepicker data-field="edate2">

                                    <a href="javascript:void(0);" class="btn btn-small color-type10 reset2" style="margin-top:2px" data-type="2">Reset</a>
                                </div>
                            </div>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>

            <form id="searchF" name="searchF" action="{{ route('abstracts', ['work_code'=>request()->work_code, 'case' => request()->case]) }}" class="sch-form-wrap">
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
                                <th scope="row">초록 접수번호</th>
                                <td class="text-left">
                                    <input type="text" name="reg_num" id="reg_num" value="{{ request()->reg_num ?? '' }}" class="form-item">
                                </td>

                                <th scope="row">Category</th>
                                <td class="text-left">
                                    <select name="category" class="form-item">
                                        <option value="">ALL</option>
                                        @foreach($abstractConfig['category'] as $key => $val)
                                            <option value="{{ $key }}" {{ (request()->category ?? '') == $key ? 'selected' : '' }}>{{ $val }}</option>
                                        @endforeach
                                    </select>
                                </td>
                            </tr>

                            <tr>
                                <th scope="row">접수자 E-Mail(ID)</th>
                                <td class="text-left">
                                    <input type="text" name="user_id" value="{{ request()->user_id ?? '' }}" class="form-item">
                                </td>

                                <th scope="row">접수자 이름</th>
                                <td class="text-left">
                                    <input type="text" name="name_kr" value="{{ request()->name_kr ?? '' }}" class="form-item">
                                </td>
                            </tr>

                            <tr>
                                <th scope="row">발표자 이름<br>(Presenting Author)</th>
                                <td class="text-left">
                                    <input type="text" name="p_name" value="{{ request()->p_name ?? '' }}" class="form-item">
                                </td>

                                <th scope="row">책임저자 이름<br>(Corresponding Author)</th>
                                <td class="text-left">
                                    <input type="text" name="c_name" value="{{ request()->c_name ?? '' }}" class="form-item">
                                </td>
                            </tr>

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

                                <th scope="row">Status</th>
                                <td class="text-left">
                                    <select name="complete" class="form-item">
                                        <option value="">ALL</option>
                                        @foreach($abstractConfig['complete'] as $key => $val)
                                            <option value="{{ $key }}" {{ (request()->complete ?? '') == $key ? 'selected' : '' }}>{{ $val }}</option>
                                        @endforeach
                                    </select>
                                </td>
                            </tr>

                            <tr>
                                <th scope="row">Abstract Title</th>
                                <td class="text-left" colspan="3">
                                    <input type="text" name="title" value="{{ request()->title ?? '' }}" class="form-item">
                                </td>


                            </tr>


                            </tbody>
                        </table>
                    </div>

                    <input type="hidden" name="li_page" value="{{ $li_page }}" readonly>

                    <div class="btn-wrap text-center">
                        <button type="submit" class="btn btn-type1 color-type17">검색</button>
                        <a href="{{ route('abstracts', ['case' => request()->case]) }}" class="btn btn-type1 color-type18">검색 초기화</a>
                        <a href="{{ route('abstracts.excel', request()->except(['page']) + ['case' => request()->case]) }}" class="btn btn-type1 color-type19">엑셀 백업</a>
                        <a href="{{ route('abstracts.word', request()->except(['page']) + ['case' => request()->case]) }}" class="btn btn-type1 color-type20">워드 백업</a>
                        <a href="{{route('abstracts.wordPreview', request()->except(['page']) + $abstractCase)}}" class="btn btn-type1 color-type3">워드백업 미리보기</a>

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
                            <a href="{{ route('abstracts') }}">전체 : {{ $total_cnt ? number_format($total_cnt) : 0 }}건 </a> |
                            <a href="{{ route('abstracts', ['case' => 'domestic']) }}">Domestic : {{ $domestic_cnt ? number_format($domestic_cnt) : 0 }}건</a> |
                            <a href="{{ route('abstracts', ['case' => 'overseas']) }}">Overseas : {{ $overseas_cnt ? number_format($overseas_cnt) : 0 }}건</a>
                        </td>
                    </tr>

                    <tr>
                        <td>Status</td>
                        <td style="text-align: left;">
                            @foreach($abstractConfig['complete'] as $key => $val)
                                <a href="{{ route('abstracts',['complete'=>$key]) }}">{{ $val }} : {{ $completeCnt[$key] ?? 0 }}건</a> @unless($loop->last) | @endunless
                            @endforeach
                        </td>
                    </tr>


                    <tr>
                        <td>Country</td>
                        <td style="text-align: left;">
                            @php
                                // 1. 전체 국가 리스트 중 DB(countryCnt)에 데이터가 있는 국가만 필터링
                                $activeCountries = [];
                                foreach($userConfig['country_kr'] as $sid => $country) {
                                    if (isset($countryCnt[$sid]) && $countryCnt[$sid] > 0) {
                                        $activeCountries[$sid] = $country;
                                    }
                                }
                            @endphp
                            @forelse($activeCountries as $sid => $country)
                                {{-- 2. 필터링된 리스트로만 루프를 돌림 --}}
                                <a href="{{ route('abstracts',['country'=>$sid]) }}">
                                    {{ $country['cn'] }} : {{ number_format($countryCnt[$sid]) }}건
                                </a>

                                {{-- 마지막이 아닐 때만 구분선 표시 --}}
                                @if(!$loop->last) | @endif

                                {{-- 6개마다 줄바꿈 (필터링된 결과 기준) --}}
                                @if($loop->iteration % 6 === 0)
                                    <br>
                                @endif
                            @empty

                            @endforelse

{{--                            @foreach($userConfig['country_kr'] as $sid => $country)--}}
{{--                                <a href="{{ route('abstracts',['country'=>$sid]) }}">{{ $country['cn'] }} : {{ $countryCnt[$sid] ?? 0 }}건</a>--}}

{{--                                @if(!$loop->last)--}}
{{--                                    |--}}
{{--                                @endif--}}

{{--                                @if(($loop->iteration % 6) === 0)--}}
{{--                                    <br>--}}
{{--                                @endif--}}
{{--                            @endforeach--}}
                        </td>
                    </tr>

                    <tr>
                        <td>Presentation Type</td>
                        <td style="text-align: left;">
                            @foreach($abstractConfig['type'] as $key => $val)
                                <a href="{{ route('abstracts',['type'=>$key]) }}">{{ $val }} : {{ $typeCnt[$key] ?? 0 }}건</a> @unless($loop->last) | @endunless
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <td>Category</td>
                        <td style="text-align: left;">
                            @foreach($abstractConfig['category'] as $key => $val)
                                <a href="{{ route('abstracts',['category'=>$key]) }}">{{ $val }} : {{ $categoryCnt[$key] ?? 0 }}건</a> @unless($loop->last) | @endunless
                            @endforeach
                        </td>
                    </tr>
                    <tr>
                        <td>Classifiaction</td>
                        <td style="text-align: left;">
                            @foreach($abstractConfig['classification'] as $key => $val)
                                <a href="{{ route('abstracts',['classification'=>$key]) }}">{{ $val }} : {{ $classificationCnt[$key] ?? 0 }}건</a>
                                @if(!$loop->last)
                                    |
                                @endif

                                @if(($loop->iteration % 4) === 0)
                                    <br>
                                @endif
                            @endforeach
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
                    @include('admin.abstract.include.elimination-list')
                    @break

                @default
                    @include('admin.abstract.include.default-list')
                    @break
            @endswitch

            {{ $list->links('pagination::custom') }}
        </div>
    </section>
@endsection

@section('addScript')
    <script>
        const dataUrl = '{{ route('abstracts.data') }}';

        const getPK = (_this) => {
            return $(_this).closest('tr').data('sid');
        }

        $(document).on('click', '.reset1 , .reset2', function () {
            var type = $(this).data('type');

            if (confirm('초기화 하시겠습니까?')) {
                callAjax(dataUrl, {
                    'case': 'abstract-reset',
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
