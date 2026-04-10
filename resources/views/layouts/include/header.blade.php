<!-- header -->
<div id="dim" class="js-dim"></div>
<header id="header" class="js-header">
    <div class="header-wrap inner-layer">

        <a href="{{ route('main') }}" class="btn btn-home"><img src="/assets/image/common/ic_home.png" alt="ICKNA 2026"></a>

        <div class="dday-wrap">
            <div class="dday-conbox">
                <img src="/assets/image/common/ic_dday.png" alt="">
                <p class="text-wrap">
                    @php
                        $target = strtotime("2026-11-26");   // 목표 날짜
                        $today = strtotime(date("Y-m-d"));   // 오늘 0시 기준
                        $diff = ($target - $today) / 86400;   // 86400 = 하루(초)

                        $ddayText = ($diff >= 0) ? "D - " . $diff : "END";
                    @endphp
                    <strong>{{ $ddayText }}</strong>
                    <span class="today">Today {{ date('Y-m-d') }}</span>
                </p>
            </div>
        </div>

        <h1 class="header-logo">
            <a href="{{ route('main') }}"><img src="/assets/image/common/img_header.png" alt="ICKNA 2026 International Congress The Korean Neurological Association"></a>
        </h1>

        <div class="util-wrap">
            <ul class="util-menu">
                <li class="home"><a href="{{ env('APP_URL') }}">HOME</a></li>
                @if(thisAuth()->check())
                    <li class="mypage"><a href="{{ route('mypage') }}">MY PAGE</a></li>
                    <li class="login"><a href="javascript:logout();">LOGOUT</a></li>
                @else
                    <li class="signup"><a href="{{ route('auth.intro') }}">SIGN UP</a></li>
                    <li class="login"><a href="{{ route('login') }}">LOGIN</a></li>
                @endif
                @auth('admin')
                    <li class="admin"><a href="{{ env('APP_URL') }}/admin">ADMIN</a></li>
                @endauth
            </ul>
        </div>

        <button type="button" class="btn btn-menu-open js-btn-menu-open"><span class="hide">메뉴 열기</span></button>
    </div>

    <nav id="gnb">
        <div class="m-gnb-header">
            <div class="m-gnb-header-top">
                <div class="dday-wrap">
                    <div class="dday-conbox">
                        <img src="/assets/image/common/ic_dday.png" alt="">
                        <p class="text-wrap">
                            @php
                                $target = strtotime("2026-11-26");   // 목표 날짜
                                $today = strtotime(date("Y-m-d"));   // 오늘 0시 기준
                                $diff = ($target - $today) / 86400;   // 86400 = 하루(초)

                                $ddayText = ($diff >= 0) ? "D - " . $diff : "END";
                            @endphp
                            <strong>{{ $ddayText }}</strong>
                            <span class="today">Today {{ date('Y-m-d') }}</span>
                        </p>
                    </div>
                </div>
                <button type="button" class="btn-menu-close js-btn-menu-close"><span class="hide">메뉴 닫기</span></button>
            </div>

            <div class="util-wrap">
                <ul class="util-menu">
                    <li class="home"><a href="{{ env('APP_URL') }}">HOME</a></li>
                    @if(thisAuth()->check())
                        <li class="mypage"><a href="{{ route('mypage') }}">MY PAGE</a></li>
                        <li class="login"><a href="javascript:logout();">LOGOUT</a></li>
                    @else
                        <li class="signup"><a href="{{ route('auth.intro') }}">SIGN UP</a></li>
                        <li class="login"><a href="{{ route('login') }}">LOGIN</a></li>
                    @endif
                    @auth('admin')
                        <li class="admin"><a href="{{ env('APP_URL') }}/admin">ADMIN</a></li>
                    @endauth
                </ul>
            </div>
        </div>

        <div class="gnb-wrap inner-layer">
            <ul class="gnb js-gnb">
                @foreach($menu['main'] as $key => $val)
                    @if($val['continue']) @continue @endif
                    @if($val['dev'] && !isDev()) @continue @endif

                    <li>
                        <a href="{{ empty($val['url']) ? route($val['route'], $val['param']) : $val['url'] }}" @if($val['blank']) target="_blank" @endif>
                            <span>{!! $val['name'] !!}</span>
                        </a>

                        @if(!empty($menu['sub'][$key]))
                            <ul>
                                @foreach($menu['sub'][$key] ?? [] as $subKey => $subVal)
                                    @if($subVal['continue']) @continue @endif
                                    @if($subVal['dev'] && !isDev()) @continue @endif

                                    <li>
                                        <a href="{{ empty($subVal['url']) ? route($subVal['route'], $subVal['param']) : $subVal['url'] }}" @if($subVal['blank']) target="_blank" @endif>
                                            {!! $subVal['name'] !!}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </nav>
</header>
<!-- //header -->