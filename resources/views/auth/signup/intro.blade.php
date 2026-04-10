@extends('layouts.web-layout')

@section('addStyle')
@endsection

@section('contents')
    <article class="sub-contents">
        <div class="page-tit-wrap inner-layer">
            <h3 class="page-tit font-sebang">Sign-Up</h3>
        </div>
        <div class="sub-conbox inner-layer">
            <div class="signup-info-box text-center">
                <img src="/assets/image/sub/ic_signup_intro.png" alt="">
                <p>
                    Please sign up for abstract submission and registration if this is your first visit. <br>
                    If you have signed up already, please <strong>log in</strong> with your ID and password.
                </p>
            </div>
            <div class="signup-intro-conbox font-sebang">
                <a href="{{ route('auth.signup',['kind'=>'domestic','step'=>'step1']) }}">
                    <img src="/assets/image/sub/img_signup01.png" alt="">
                    <span class="tit">Domestic</span>
                </a>
                <a href="{{ route('auth.signup',['kind'=>'overseas','step'=>'step1']) }}">
                    <img src="/assets/image/sub/img_signup02.png" alt="">
                    <span class="tit">International</span>
                </a>
            </div>
        </div>
    </article>
@endsection

@section('addScript')
    <script>
        const form = '#register-frm';
        const dataUrl = '{{ route('auth.data') }}';

        const boardSubmit = () => {
            let ajaxData = newFormData(form);

            callMultiAjax(dataUrl, ajaxData);
        }
    </script>

    @yield('reg-script')
@endsection
