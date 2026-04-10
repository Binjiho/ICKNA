@extends('layouts.web-layout')

@section('addStyle')
    <link href="/assets/css/board_notice.css" rel="stylesheet">
@endsection

@section('contents')
    <article class="sub-contents">
        <div class="sub-conbox inner-layer">
            <!-- s:board -->
            @include('layouts.include.sub-tit-wrap')

{{--            <div class="sch-wrap type1">--}}
{{--                <form action="{{ route('board', ['code' => $code]) }}" method="get">--}}
{{--                    <feildset>--}}
{{--                        <legend class="hide">검색</legend>--}}
{{--                        <div class="form-group">--}}
{{--                            @if($boardConfig['use']['category'])--}}
{{--                                <select name="category" id="category" class="form-item sch-cate">--}}
{{--                                    @foreach($boardConfig['category']['item'] as $key => $val)--}}
{{--                                        <option value="{{ $key }}" {{ request()->input('search', '') == $key ? 'selected' : '' }}>{{ $val }}</option>--}}
{{--                                    @endforeach--}}
{{--                                </select>--}}
{{--                            @endif--}}

{{--                            <select name="search" id="search" class="form-item sch-cate">--}}
{{--                                @foreach($boardConfig['search'] as $key => $val)--}}
{{--                                    <option value="{{ $key }}" {{ request()->input('search', '') == $key ? 'selected' : '' }}>{{ $val }}</option>--}}
{{--                                @endforeach--}}
{{--                            </select>--}}

{{--                            <input type="text" name="keyword" id="keyword" class="form-item sch-key" placeholder="검색어를 입력하세요.">--}}
{{--                            <button type="submit" class="btn btn-sch">검색</button>--}}
{{--                        </div>--}}
{{--                    </feildset>--}}
{{--                </form>--}}
{{--            </div>--}}

            <div id="board" class="board-wrap board-notice-type1">
                <ul class="board-list">
                    <li class="list-head">
                        <div class="bbs-no bbs-col-xs n-bar">No</div>
                        <div class="bbs-tit n-bar">Title</div>
                        <div class="bbs-file bbs-col-xs">File</div>
                        <div class="bbs-cate bbs-col-s n-bar">Hits</div>
                        <div class="bbs-date bbs-col-m">Date</div>
                        @if(isAdmin())
                        <div class="bbs-show bbs-col-s">Open</div>
                        <div class="bbs-admin bbs-col-s">M/D</div>
                        @endif
                    </li>

                    @foreach($notice ?? [] as $row)
                        <!-- 공지 -->
                        <li class="active" data-sid="{{ $row->sid }}">
                            <div class="bbs-no bbs-col-xs n-bar">
                                <img src="/assets/image/board/notice/ic_notice.png" alt="공지" class="ic-notice">
                            </div>
                            <div class="bbs-tit n-bar">
                                <a href="{{ route('board.view', ['code' => $code, 'sid' => $row->sid]) }}" class="ellipsis2">
                                    {{ $row->subject }}
                                </a>

                                {!! $row->isNew() !!}
                            </div>

                            <div class="bbs-file bbs-col-xs">
                                @if($row->files_count > 0)
                                <img src="/assets/image/board/notice/ic_attach_file.png" alt="">
                                @endif
                            </div>
                            <div class="bbs-hit bbs-col-s n-bar">{{ number_format($row->ref) }}</div>
                            <div class="bbs-name bbs-col-m">{{ $row->created_at->format('Y-m-d') }}</div>


                            @if( isAdmin())
                                <div class="bbs-show bbs-col-s">
                                    <select class="form-item hide-select">
                                        @foreach($boardConfig['options']['hide'] as $key => $val)
                                            <option value="{{ $key }}" {{ $key == $row->hide ? 'selected' : '' }}>{{ $val }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="bbs-admin bbs-col-s">
                                    <div class="btn-admin">
                                        <a href="{{ route('board.upsert', ['code' => $code, 'sid' => $row->sid]) }}" class="btn btn-modify"><span class="hide">수정</span></a>
                                        <a href="javascript:void(0);" class="btn btn-delete board-delete"><span class="hide">삭제</span></a>
                                    </div>
                                </div>
                            @endif
                        </li>
                    @endforeach

                    @forelse($list ?? [] as $row)
                        <!-- 게시글 -->
                        <li  data-sid="{{ $row->sid }}">
                            <div class="bbs-no bbs-col-xs n-bar">
                                {{ $row->seq }}
                            </div>
                            <div class="bbs-tit n-bar">
                                <a href="{{ route('board.view', ['code' => $code, 'sid' => $row->sid]) }}" class="ellipsis2">
                                    {{ $row->subject }}
                                </a>

                                {!! $row->isNew() !!}
                            </div>

                            <div class="bbs-file bbs-col-xs">
                                @if($row->files_count > 0)
                                <img src="/assets/image/board/notice/ic_attach_file.png" alt="">
                                @endif
                            </div>
                            <div class="bbs-hit bbs-col-s n-bar">{{ number_format($row->ref) }}</div>
                            <div class="bbs-name bbs-col-m">{{ $row->created_at->format('Y-m-d') }}</div>


                            @if( isAdmin())
                                <div class="bbs-show bbs-col-s">
                                    <select class="form-item hide-select">
                                        @foreach($boardConfig['options']['hide'] as $key => $val)
                                            <option value="{{ $key }}" {{ $key == $row->hide ? 'selected' : '' }}>{{ $val }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="bbs-admin bbs-col-s">
                                    <div class="btn-admin">
                                        <a href="{{ route('board.upsert', ['code' => $code, 'sid' => $row->sid]) }}" class="btn btn-modify"><span class="hide">수정</span></a>
                                        <a href="javascript:void(0);" class="btn btn-delete board-delete"><span class="hide">삭제</span></a>
                                    </div>
                                </div>
                            @endif
                        </li>

                        @if($boardConfig['use']['reply'])
                            @foreach($row->replies as $reply)
                                <!-- 답글 -->
                                <li class="reply" data-b_sid="{{ $row->sid }}" data-sid="{{ $reply->sid }}">
                                    <div class="list-con">
                                        <div class="bbs-tit">
                                            <a href="{{ route('board.reply.view', ['code' => $code, 'b_sid' => $row->sid, 'sid' => $reply->sid]) }}" class="ellipsis2">{{ $reply->subject ?? '' }}</a>

                                            {!! $reply->isNew() !!}
                                        </div>

                                        <span class="bbs-name">{{ $reply->writer }}</span>
                                        <span class="bbs-date">{{ $reply->created_at->format('Y-m-d') }}</span>
                                        <span class="bbs-hit">{{ number_format($reply->ref) }}</span>
                                    </div>

                                    @if(!isMobile() && isAdmin())
                                        <div>
                                            <div class="bbs-admin">
                                                <select class="form-item reply-hide-select">
                                                    @foreach($boardConfig['options']['hide'] as $key => $val)
                                                        <option value="{{ $key }}" {{ $key == $reply->hide ? 'selected' : '' }}>{{ $val }}</option>
                                                    @endforeach
                                                </select>

                                                <a href="{{ route('board.reply.upsert', ['code' => $code, 'b_sid' => $row->sid, 'sid' => $reply->sid]) }}" class="btn btn-modify"><span class="hide">수정</span></a>
                                                <a href="javascript:void(0);" class="btn btn-delete reply-delete"><span class="hide">삭제</span></a>
                                            </div>
                                        </div>
                                    @endif
                                </li>
                            @endforeach
                        @endif
                    @empty
                        @if(empty($notice) /* 리스트도 없고 공지사항도 없을때 */)
                            <!-- no data -->
                            <li class="no-data text-center">
                                No Contents.
                            </li>
                        @endif
                    @endforelse
                </ul>


                @if( isAdmin() )
                    <div class="btn-wrap text-right">
                        <a href="{{ route('board.upsert', ['code' => $code]) }}" class="btn btn-board btn-write">Write</a>
                    </div>
                @endif


                <div class="paging-wrap">
                    {{ $list->links('pagination::custom') }}
                </div>
            </div>
            <!-- //e:board -->
        </div>
    </article>
@endsection

@section('addScript')
    @include("board.default-script")

    @if( isAdmin())
        <script>
            $(document).on('change', '.hide-select', function() {
                const ajaxData = {
                    case: 'db-change',
                    sid: getPK(this),
                    column: 'hide',
                    value: $(this).val(),
                }

                callAjax(dataUrl, ajaxData);
            });

            $(document).on('click', '.board-delete', function() {
                const ajaxData = {
                    case: 'board-delete',
                    sid: getPK(this),
                }

                if (confirm('정말로 삭제 하시겠습니까?')) {
                    callAjax(dataUrl, ajaxData);
                }
            });

            $(document).on('change', '.reply-hide-select', function() {
                const ajaxData = {
                    case: 'db-change',
                    sid: getPK(this),
                    b_sid: $(this).closest('li').data('b_sid'),
                    column: 'hide',
                    value: $(this).val(),
                }

                callAjax(dataReplyUrl, ajaxData);
            });

            $(document).on('click', '.reply-delete', function() {
                const ajaxData = {
                    case: 'reply-delete',
                    b_sid: $(this).closest('li').data('b_sid'),
                    sid: getPK(this),
                }

                if (confirm('정말로 삭제 하시겠습니까?')) {
                    callAjax(dataReplyUrl, ajaxData);
                }
            });
        </script>
    @endif
@endsection
