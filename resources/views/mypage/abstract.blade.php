@extends('layouts.web-layout')

@section('addStyle')
@endsection

@section('contents')
    <article class="sub-contents">
        <div class="page-tit-wrap inner-layer">
            <h3 class="page-tit font-sebang">Abstract Submission</h3>
        </div>
        <div class="sub-conbox inner-layer">
            <div class="btn-wrap text-right mt-0 mb-20">
{{--                <a href="#" class="btn btn-type1 color-type4">To make a new submission</a>--}}
                <a href="{{ route('abstracts.regist') }}" class="btn btn-type1 color-type4">To make a new submission</a>
            </div>
            <div class="table-wrap scroll-x touch-help">
                <table class="cst-table">
                    <caption class="hide">Abstract Submission</caption>
                    <colgroup>
                        <col style="width: 8%;">
                        <col style="width: 15%;">
                        <col>
                        <col style="width: 12%;">
                        <col style="width: 18%;">
                    </colgroup>
                    <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Abstract No.</th>
                        <th scope="col">Abstract Title</th>
                        <th scope="col">Status</th>
                        <th scope="col">Review / Modify</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($list as $row)
                    <tr data-sid="{{ $row->sid }}">
                        <td>{{ $row->seq }}</td>
                        <td>{{ $row->reg_num ?? '' }}</td>
                        <td class="text-left">
                            {{ $row->title ?? '' }}
                        </td>
                        @if($row->del == 'Y')
                            <td>
                                <strong class="text-red">Withdraw</strong>
                            </td>
                        @else
                            <td>
                                <strong class="text-{{ ($row->complete ?? '') == 'Y' ? 'blue' : 'red'  }}">{{ ($row->complete ?? '') == 'Y' ? 'Complete' : 'In process'  }}</strong>
                            </td>
                        @endif
                        <td>
                            @php
                            //2차 등록 기간인 경우 1차 등록 기간에 접수한 초록은 수정 및 삭제 버튼 숨김 처리 해주세요.
                            $now = \Carbon\Carbon::now();
                            $edate1 = \Carbon\Carbon::parse($absSetting->edate1 ?? '');
                            $edate2 = \Carbon\Carbon::parse($absSetting->edate2 ?? '');

                            $canModifyOrDelete = false;

                            // 1차 접수 건: 현재 1차 기간이고 1차 마감일 전일 때만 허용
                            if ($row->round == 1 && $round == 1 && $now->lte($edate1)) {
                                $canModifyOrDelete = true;
                            }
                            // 2차 접수 건: 현재 2차 기간이고 2차 마감일 전일 때만 허용
                            elseif ($row->round == 2 && $round == 2 && $now->lte($edate2)) {
                                $canModifyOrDelete = true;
                            }

                            if($row->del == 'Y'){
                                $canModifyOrDelete = false;
                            }

                            // 마스터 IP는 항상 허용
                            if(masterIp()) {
//                                $canModifyOrDelete = true;
                            }
                            @endphp
                            <div class="btn-wrap">
                                @if( ($row->complete ?? '') == 'Y' )
                                <a href="{{ route('abstracts.preview_pop',['sid'=>$row->sid]) }}" class="btn btn-small btn-mypage btn-preview btn-line color-type4 call-popup" data-name="abstract-preview" data-width="950" data-height="900">Preview</a>
                                @endif
                                @if($canModifyOrDelete)
                                    {{-- 1) Modify 버튼 --}}
                                    <a href="{{ route('abstracts.modify',['sid'=>$row->sid]) }}" class="btn btn-small btn-mypage color-type1">Modify</a>

                                    {{-- 2) Delete 버튼 --}}
                                    <a href="javascript:;" class="btn btn-small btn-mypage color-type7 btn-del">Delete</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    @endforelse

                    </tbody>
                </table>
            </div>
        </div>
    </article>
@endsection

@section('addScript')
    <script>
        const dataUrl = '{{ route('mypage.data') }}';

        const getPK = (_this) => {
            return $(_this).closest('tr').data('sid');
        }

        $(document).on('click', '.btn-del', function () {
            if (confirm('Are you sure you want to delete it?')) {
                callAjax(dataUrl, {
                    'case': 'abstract-delete',
                    'sid': getPK(this),
                });
            }
        });
    </script>
@endsection
