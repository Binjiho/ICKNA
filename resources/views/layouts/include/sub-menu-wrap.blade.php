<article class="sub-menu-wrap">
    <div class="inner-layer">
        <ul class="sub-menu-list ">
            <li class="sub-menu-depth01">
                <a href="javascript:;" class="btn-sub-menu js-btn-sub-menu">{{ $menu['main'][$main_key]['name'] }}</a>
                <ul>
                    @foreach($menu['main'] ?? [] as $key => $val)
                        @if($val['continue']) @continue @endif
                        @if($val['dev'] && !isDev()) @continue @endif

                        <li class="{{ ($main_key ?? '') == $key ? 'on':'' }}"><a href="{{ empty($val['url']) ? route($val['route'], $val['param']) : $val['url'] }}" >{{ $val['name'] }}</a></li>
                    @endforeach
                </ul>
            </li>


            <li class="sub-menu-depth02">
                <a href="javascript:void(0);" class="btn-sub-menu js-btn-sub-menu">{{ $menu['sub'][$main_key][$sub_key ?? '']['name'] ?? '' }}</a>

                <ul>
                    @foreach($menu['sub'][$main_key] ?? [] as $subKey => $subVal)
                        @if($subVal['continue']) @continue @endif
                        @if($subVal['dev'] && !isDev()) @continue @endif

                        <li @if($subKey == ($sub_key ?? '')) class="on" @endif>
                            <a href="{{ empty($subVal['url']) ? route($subVal['route'], $subVal['param']) : $subVal['url'] }}">
                                {!! $subVal['name'] !!}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </li>
        </ul>
    </div>
</article>
