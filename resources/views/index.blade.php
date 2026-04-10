@extends('layouts.web-layout')

@section('addStyle')
@endsection

@section('contents')
    <section id="container" class="main">
        <h2 class="hide">ICKNA 2026</h2>
        <article class="main-visual">
            <div class="main-visual-wrap js-main-visual cf">
                <div class="main-visual-con main-visual-con01">
                    <div class="inner-layer">
                        <div class="main-visual-text">
                            <h2 class="main-visual-tit">
                                <img src="/assets/image/main/img_main_visual_tit01.png" alt="">
                            </h2>
                        </div>
                    </div>
                </div>
            </div><!--// main-visual-wrap-->
            <div class="main-dday-wrap">
                <div class="main-dday-con">
                    @php
                        $target = strtotime("2026-08-31");   // 목표 날짜
                        $today = strtotime(date("Y-m-d"));   // 오늘 0시 기준
                        $diff = ($target - $today) / 86400;   // 86400 = 하루(초)

                        $ddayText = ($diff >= 0) ? "D - " . $diff : "END";
                    @endphp
                    <span class="info">Deadline for Abstract Submission</span>
                    <p class="dday">August 31 (Mon), 2026</p>
                    <span class="count">{{ $ddayText }}</span>
                </div>
                <div class="main-dday-con">
                    @php
                        $target = strtotime("2026-09-20");   // 목표 날짜
                        $today = strtotime(date("Y-m-d"));   // 오늘 0시 기준
                        $diff = ($target - $today) / 86400;   // 86400 = 하루(초)

                        $ddayText = ($diff >= 0) ? "D - " . $diff : "END";
                    @endphp
                    <span class="info">Notification of Abstract Acceptance</span>
                    <p class="dday">September 20 (Sun), 2026</p>
                    <span class="count">{{ $ddayText }}</span>
                </div>
                <div class="main-dday-con">
                    @php
                        $target = strtotime("2026-10-18");   // 목표 날짜
                        $today = strtotime(date("Y-m-d"));   // 오늘 0시 기준
                        $diff = ($target - $today) / 86400;   // 86400 = 하루(초)

                        $ddayText = ($diff >= 0) ? "D - " . $diff : "END";
                    @endphp
                    <span class="info">Pre-Registration Deadline</span>
                    <p class="dday">October 18 (Sun), 2026</p>
                    <span class="count">{{ $ddayText }}</span>
                </div>
            </div>
        </article>
        <article class="main-contents">
            <div class="inner-layer">
                <div class="main-conbox main-quick-conbox">
                    <div class="main-quick-wrap">
                        <p class="tit">Quick Menu</p>
                        <ul class="main-quick-menu">
                            <li>
                                <a href="{{ route('registration.guideline') }}">
                                    Registration
                                    <span class="icon"><img src="/assets/image/main/ic_main_quick01.png" alt=""></span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('program.glance') }}">
                                    Program
                                    <span class="icon"><img src="/assets/image/main/ic_main_quick02.png" alt=""></span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('abstract.guideline') }}">
                                    Abstract<br>
                                    Submission
                                    <span class="icon"><img src="/assets/image/main/ic_main_quick03.png" alt=""></span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('sponsor.our') }}">
                                    Sponsorship
                                    <span class="icon"><img src="/assets/image/main/ic_main_quick04.png" alt=""></span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </article>
        <article class="main-contents">
            <div class="inner-layer main-d-flex">

                <div class="main-conbox main-notice-conbox">

                    <div class="main-tit-wrap has-btn">
                        <h3 class="main-tit">Notice</h3>
                        <div class="main-rolling-btn-wrap">
                            <button class="btn-rolling prev btn-notice-prev" type="button"><span class="hide">Previous</span></button>
                            <button class="btn-rolling next btn-notice-next" type="button"><span class="hide">Next</span></button>
                            <a href="{{ route('board',['code'=>'notice']) }}" class="btn btn-notice-more"><span class="hide">More View</span></a>
                        </div>
                    </div>

                    <div class="main-notice-wrap">
                        <div class="notice-rolling js-notice-rolling">
                            @forelse($notice_list as $row)
                                <div class="notice-con">
                                    <a href="{{ route('board.view', ['code' => 'notice', 'sid' => $row->sid]) }}">
                                        <strong class="tit">{{ $row->subject }}</strong>
                                        <p class="con ellipsis3">{!! strip_tags($row->contents)  !!}</p>
{{--                                        <p class="con ellipsis3">{!! preg_replace(['/<img[^>]*>/i', '/<p[^>]*>(?:\s|&nbsp;)*<\/p>/i'], '', $row->contents) !!}</p>--}}
                                        <span class="date">{{ $row->created_at->format('Y-m-d') }}</span>
                                    </a>
                                </div>
                            @empty

                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="main-conbox main-poster-conbox">
                    <ul class="main-poster">
                        <li>
                            <a href="javascript:alert('will be updated.');">
                                <span>ICKNA 2026 <strong>Poster</strong></span>
                                <span class="icon"><img src="/assets/image/main/ic_main_poster.png" alt=""></span>
                            </a>
                        </li>
                        <li>
                            <a href="javascript:alert('will be updated.');">
                                <span>ICKNA 2026 <strong>Proceedings</strong></span>
                                <span class="icon"><img src="/assets/image/main/ic_main_proceedings.png" alt=""></span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </article>
        <article class="sponsor-wrap">
            <div class="inner-layer">
                <div class="sponsor-rolling-wrap">
                    <div class="main-tit-wrap has-btn">
                        <span class="main-tit">Sponsor</span>
                        <div class="main-rolling-btn-wrap">
                            <button class="btn-rolling prev btn-sponsor-prev" type="button"><span class="hide">Previous</span></button>
                            <button class="btn-rolling next btn-sponsor-next" type="button"><span class="hide">Next</span></button>
                        </div>
                    </div>
                    <div class="sponsor-rolling js-sponsor-rolling">
                        <a href="#n"><img src="/assets/image/common/img_sponsor_banner.png" alt=""></a>
                        <a href="#n"><img src="/assets/image/common/img_sponsor_banner.png" alt=""></a>
                        <a href="#n"><img src="/assets/image/common/img_sponsor_banner.png" alt=""></a>
                        <a href="#n"><img src="/assets/image/common/img_sponsor_banner.png" alt=""></a>
                        <a href="#n"><img src="/assets/image/common/img_sponsor_banner.png" alt=""></a>
                    </div>

                </div>
            </div>
        </article>
    </section>
@endsection

@section('addScript')
    @isset($layerPopups)
        @include('popup.board.layer-popup')
        @include('popup.board.layer-popup-script')
    @endisset

    @isset($rollingPopups)
        @include('popup.board.rolling-popup')
        @include('popup.board.rolling-popup-script')
    @endisset
@endsection
