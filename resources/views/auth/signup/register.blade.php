@extends('layouts.web-layout')

@section('addStyle')
@endsection

@section('contents')
    <article class="sub-contents">
        <div class="page-tit-wrap inner-layer">
            <h3 class="page-tit font-sebang">Sign-Up</h3>
        </div>
        <div class="sub-conbox inner-layer">
            <div class="step-list-wrap">
                <ol class="step-list">
                    <li class="{{ ($step ?? '') == 'step1' ? 'on':'' }}">
                        <span class="tit"><strong>Step 01</strong>Privacy Policy Agreement</span>
                        <span class="icon"><img src="/assets/image/sub/ic_signup_step01.png" alt=""></span>
                    </li>
                    <li class="{{ ($step ?? '') == 'step2' ? 'on':'' }}">
                        <span class="tit"><strong>Step 02</strong>Create Account</span>
                        <span class="icon"><img src="/assets/image/sub/ic_signup_step02.png" alt=""></span>
                    </li>
                    <li class="{{ ($step ?? '') == 'step3' ? 'on':'' }}">
                        <span class="tit"><strong>Step 03</strong>Confirm & Complete</span>
                        <span class="icon"><img src="/assets/image/sub/ic_signup_step03.png" alt=""></span>
                    </li>
                </ol>
            </div>
            <div class="write-form-wrap">

            <form action="{{ route('auth.signup',['step'=>($next_step ?? 'step1') , 'kind'=>$kind ]) }}" method="post" id="register-frm" enctype="multipart/form-data" data-case="register-{{ $step ?? 'step1' }}" data-sid="{{ !empty($register) ? $register->sid : 0 }}">
                <input type="hidden" name="kind" id="kind" value="{{ $kind }}" readonly>

                @include("auth.signup.form.{$kind}.{$step}")

                @if(($step ?? '') == 'step3')
                    <div class="btn-wrap text-center">
                        <a href="{{ route('main') }}" class="btn btn-type1 btn-line color-type1">HOME</a>
                        {{-- <a href="{{ route('mypage') }}" class="btn btn-type1 color-type5">My page</a> --}}
                        <a href="{{ route('abstract.guideline') }}" class="btn btn-type1 color-type2">Go to Abstract Submission</a>
                        <a href="{{ route('registration.guideline') }}" class="btn btn-type1 color-type3">Go to Online Registration</a>
                    </div>
                @else
                    <div class="btn-wrap text-center">
                        <a href="{{ route('main') }}" class="btn btn-type1 color-type1">Cancel</a>
                        <button type="submit" class="btn btn-type1 color-type4">Submit</button>
                    </div>
                @endif
            </form>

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
