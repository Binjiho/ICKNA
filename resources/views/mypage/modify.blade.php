@extends('layouts.web-layout')

@section('addStyle')
@endsection

@section('contents')
    <article class="sub-contents">
        <div class="sub-conbox inner-layer">

            <form action="" method="post" id="register-frm" enctype="multipart/form-data" data-case="user-modify" data-sid="{{ !empty($user) ? $user->sid : 0 }}">

                @include("auth.signup.form.{$user->kind}.step2")

                <div class="btn-wrap text-center">
                    <a href="{{ route('mypage') }}" class="btn btn-type1 color-type4 btn-line">Cancel</a>
                    <button type="submit" class="btn btn-type1 color-type2">{{ !empty($user->sid) ? 'Modify' : 'Submit' }}</button>
                </div>

            </form>

        </div>
    </article>
@endsection

@section('addScript')
    <script>
        const form = '#register-frm';
        const dataUrl = '{{ route('mypage.data') }}';

        const boardSubmit = () => {
            let ajaxData = newFormData(form);

            callMultiAjax(dataUrl, ajaxData);
        }
    </script>

    @yield('reg-script')
@endsection
