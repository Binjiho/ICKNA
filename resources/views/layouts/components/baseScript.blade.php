{{-- Scripts --}}
<script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('assets/js/jquery-ui.min.js') }}"></script>
<script src="{{ asset('assets/js/slick.min.js') }}"></script>
<script src="{{ asset('assets/js/jquery.rwdImageMaps.js') }}"></script>
<script src="{{ asset('assets/js/common.js') }}"></script>

<script src="{{ asset('plugins/moment/js/moment.min.js') }}"></script>
<script src="{{ asset('plugins/crypto-js/crypto-js.min.js') }}"></script>
<script src="{{ asset('plugins/flatpickr/js/flatpickr.min.js') }}"></script>
<script src="{{ asset('plugins/flatpickr/js/flatpickr-ko.min.js') }}"></script>
<script src="{{ asset('plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script src="{{ asset('script/app/app.common.js') }}?v={{ config('site.app.asset_version') }}"></script>

@if(Session::has('msg'))
    <script>
        var alertMsg = {!! json_encode(Session::get('msg')) !!};
        if(alertMsg) {
            alert(alertMsg);
            // 알럿 띄운 후 세션 강제 삭제 (다음 새로고침 때 안 뜨게)
            @php Session::forget('msg'); @endphp
        }
    </script>
@endif

{{--@if(Session::has('msg') && !empty(Session::get('msg')))--}}
{{--    <script>--}}
{{--        alert(@json(session()->pull('msg')));--}}
{{--    </script>--}}
{{--@endif--}}

@if(auth('web')->check())
    <script>
        const logout = () => {
            if (confirm('로그아웃 하시겠습니까?')) {
                callAjax('{{ route('logout') }}', {});
            }
        }
    </script>
@endif