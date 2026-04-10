@extends('layouts.web-layout')

@section('addStyle')
@endsection

@section('contents')
    <article class="sub-contents">
        <div class="page-tit-wrap inner-layer">
            <h3 class="page-tit font-sebang">Login</h3>
        </div>
        <div class="sub-conbox inner-layer">
            <div class="login-form-wrap cf">
                <div class="form-conbox">
                    <form id="login-frm" method="post">
                        <fieldset>
                            <legend class="hide">LOGIN</legend>
                            <div class="login-conbox">
                                <h3 class="login-tit">
                                    <img src="/assets/image/sub/ic_login.png" alt="">
                                </h3>
                                <p class="info-text">
                                    If you have already signed up, please log in with your ID(E-mail) and password.
                                </p>
                                <div class="input-box">
                                    <input type="text" name="user_id" id="user_id" class="form-item" placeholder="ID(E-mail)">
                                    <input type="password" name="password" id="password" class="form-item" placeholder="Password">
                                    <button type="submit" class="btn btn-login">LOGIN</button>
                                    <div class="btn-wrap">
                                        <a href="{{ route('auth.forget-id') }}" class="btn btn-line">Forgotten your ID?</a>
                                        <a href="{{ route('auth.forget-password') }}" class="btn btn-line">Find Password</a>
                                        <p>
                                            * <span class="highlights">Please sign up if this is your first visit.</span>
                                        </p>
                                        <a href="{{ route('auth.intro') }}" class="btn btn-signup">Sign up</a>
                                    </div>
                                </div>
                            </div>
                        </fieldset>
                    </form>
                </div>
            </div>
        </div>
    </article>
@endsection

@section('addScript')
    <script>
        const form = '#login-frm';
        const dataUrl = '{{ route('login') }}';

        $(document).on('submit', form, function () {

            const user_id = $('#user_id');
            if (isEmpty(user_id.val())) {
                alert('Please enter ID(E-mail)');
                user_id.focus();
                return false;
            }

            const password = $('#password');
            if (isEmpty(password.val())) {
                alert('Please enter Password');
                password.focus();
                return false;
            }

            callAjax(dataUrl, formSerialize(form));
        });
    </script>
@endsection
