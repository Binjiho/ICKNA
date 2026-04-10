@extends('layouts.web-layout')

@section('addStyle')
@endsection

@section('contents')
    <article class="sub-contents">
        <div class="page-tit-wrap inner-layer">
            <h3 class="page-tit font-sebang">Forgotten your password?</h3>
        </div>
        <div class="sub-conbox inner-layer">
            <div class="find-form-wrap">
                <form id="forget-frm" action="" method="post" data-case="forget-password">
                    <fieldset>
                        <legend class="hide">Forgotten your password?</legend>
                        <div class="find-conbox find-pw-conbox">
                            <h3 class="find-tit">
                                <img src="/assets/image/sub/ic_find_pw.png" alt="">
                                <strong>Forgotten your password?</strong>
                            </h3>
                            <p>
                                If you do not remember your password, please enter your ID(Email). <br>
                                Temporary password will be sent out to your e-mail. <br>
                                After you login with the temporary password, you may change to a new password at personal information.
                            </p>
                            <div class="input-box">
                                <input type="text" name="user_id" id="user_id" class="form-item" placeholder="ID (E-mail)">
                                <div class="btn-wrap">
                                    <button type="submit" class="btn btn-find">Find Password</button>
                                </div>
                            </div>
                            <ul class="list-type list-type-bar">
                                <li>If you don’t remember your e-mail address, please contact the secretariat.</li>
                            </ul>
                        </div>
                    </fieldset>
                </form>
            </div>
        </div>
    </article>
@endsection

@section('addScript')
    <script>
        const frm = '#forget-frm';
        const dataUrl = '{{ route('auth.data') }}';

        $(document).on('submit', frm, function() {

            if (isEmpty($("[name='user_id']").val())) {
                alert('Please enter ID.');
                $("input[name='user_id']").focus();
                return false;
            }
            boardSubmit();
        });

        const boardSubmit = () => {

            callAjax(dataUrl, formSerialize(frm));
        }

    </script>
@endsection
