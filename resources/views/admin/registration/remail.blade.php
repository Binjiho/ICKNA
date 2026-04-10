@extends('layouts.popup-layout')

@section('addStyle')
    <style>
        .abstract-item { margin-bottom: 40px; }
        .abstract-item:last-child { margin-bottom: 0; }

        .recipient-info {
            color: #21439c;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .resend-input {
            border: 1px solid #ccc;
            width: 100%;
            height: 35px;
            padding: 5px;
        }
        .help-text { color: red; font-size: 12px; margin-top: 5px; }

        .recipient-group {
            margin-top: 40px; /* 수신자 사이의 간격 */
            padding-top: 30px;
            border-top: 1px dashed #ddd; /* 수신자 구분을 위한 점선 */
        }

        /* 첫 번째 수신자 그룹은 간격 제외 */
        .recipient-group:first-of-type {
            margin-top: 10px;
            padding-top: 0;
            border-top: none;
        }
    </style>
@endsection

@section('contents')
    <div style="padding: 30px; padding-bottom: 50px;">
        <div class="mail-list-container">

                <div class="abstract-item">
                    <h3 class="recipient-info" style="font-size: 18px; padding-top: 20px;">접수번호 : {{ $reg->reg_num ?? '' }}</h3>

                    <div class="recipient-group">
                        <div class="recipient-info">
                            {{ $reg->user->user_id ?? '' }} / {{ $reg->user->first_name ?? '' }} {{ $reg->user->last_name ?? '' }}
                        </div>

                        <div style="padding: 10px; ">
                            @if( ($reg->pay_status ?? '') == 'N' )
                                @include('template.registration-create', ['reg' => $reg])
                            @elseif( ($reg->pay_status ?? '') == 'Y' )
                                @include('template.registration-ok', ['reg' => $reg])
                            @elseif( ($reg->pay_status ?? '') == 'T' )
                                @include('template.registration-refund', ['reg' => $reg])
                            @endif
                        </div>
                    </div>

                </div>



        <form id="resend-frm" method="post" data-sid="{{ request()->sid }}" data-case="resend-mail" style="margin-top: 65px;">
            <fieldset>
                <div class="sub-tit-wrap">
                    <h3 class="sub-tit">Registration 메일 재발송</h3>
                    <p class="help-text">
                        ** 발송 이메일 입력하지 않고 [메일 발송] 버튼 클릭 시 해당 접수자에게 메일이 발송됩니다.

                    </p>
                    <p class="help-text">
                        ** 발송 이메일 입력 후 메일 발송 클릭 시 입력한 메일 계정으로만 메일이 발송 됩니다.
                    </p>
                </div>

                <table class="cst-table">
                    <colgroup>
                        <col style="width: 20%;">
                        <col>
                        <col style="width: 20%;">
                    </colgroup>

                    <tbody>
                    <tr>
                        <td>발송 이메일</td>
                        <td>
                            <input type="text" name="email" id="email" class="resend-input">
                        </td>
                        <td>
                            <div class="btn-wrap text-center">
                                <button type="button" class="btn btn-type1 color-type4" id="resend">메일 발송</button>
                            </div>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </fieldset>
        </form>
    </div>
@endsection

@section('addScript')
    <script>
        const dataUrl = '{{ route('registration.data') }}';
        const form = '#resend-frm';

        $(document).on('click', '#resend', function () {
            const email = $('#email').val();

            // if ( isEmpty(email) ) {
            //     alert('이메일을 입력해주세요.');
            //     $('#email').focus();
            //     return false;
            // }

            if (!isEmpty(email) && !emailCheck(email)) {
                alert('올바른 이메일 형식이 아닙니다.');
                $('#email').focus();
                return false;
            }

            callAjax(dataUrl, formSerialize(form));
        });
    </script>
@endsection
