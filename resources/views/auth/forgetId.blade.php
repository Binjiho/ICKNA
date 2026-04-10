@extends('layouts.web-layout')

@section('addStyle')
@endsection

@section('contents')
    <article class="sub-contents">
        <div class="page-tit-wrap inner-layer">
            <h3 class="page-tit font-sebang">Forgotten your ID?</h3>
        </div>
        <div class="sub-conbox inner-layer">
            <div class="find-form-wrap">
                <form id="forget-frm" action="" method="post" data-case="forget-uid">
                    <fieldset>
                        <legend class="hide">Forgotten your id?</legend>
                        <div class="find-conbox">
                            <h3 class="find-tit">
                                <img src="/assets/image/sub/ic_find_id.png" alt="">
                                <strong>Forgotten your ID?</strong>
                            </h3>
                            <div class="radio-wrap cst text-center">
                                <label for="kind1" class="radio-group">
                                    <input type="radio" name="kind" id="kind1" value="domestic" checked="">Domestic
                                </label>
                                <label for="kind2" class="radio-group">
                                    <input type="radio" name="kind" id="kind2" value="overseas" >Overseas
                                </label>
                            </div>
                            <div class="input-box kind">
                                <div class="form-group">
                                    <label for="find-name" class="country">국문이름</label>
                                    <input type="text" name="name_kr" id="find-name" class="form-item" placeholder="국문이름" onlyKo>
                                </div>
                                <div class="form-group">
                                    <label for="find-phone" class="phone">휴대폰번호 뒤 4자리</label>
                                    <input type="text" name="mobile" id="find-phone" class="form-item" placeholder="휴대폰번호 뒤 4자리" maxlength="4" onlyNumber>
                                </div>
                                <div class="btn-wrap">
                                    <button type="submit" class="btn btn-find">Search</button>
                                </div>
                            </div>
                            <div class="input-box kind-overseas" style="display: none;">
                                <div class="form-group">
                                    <label for="find-name" class="country">Country</label>
                                    <select name="country" id="" class="form-item">
                                        <option value="">Country choice</option>
                                        @foreach($userConfig['country'] as $key => $val)
                                            <option value="{{ $key }}" {{ ($user->country ?? '') == $key ? 'selected' : '' }} data-cnum="{{ $val['cnum'] }}" >{{ $val['cn'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="" class="name">Name</label>
                                    <div class="form-group n2">
                                        <input type="text" name="first_name" id="first_name" class="form-item" placeholder="First Name" enname>
                                        <input type="text" name="last_name" id="last_name" class="form-item" placeholder="Last Name" enname>
                                    </div>
                                </div>
                                <div class="btn-wrap">
                                    <button type="submit" class="btn btn-find">Search</button>
                                </div>
                            </div>
                            <div class="result-conbox text-center" id="result_text" style="display: none;">
                                Your ID (E-Mail) : <span></span>
                            </div>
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

        $(function(e){
            $('input[name="kind"]').on('change',function(e){
                if($('#kind1').is(':checked')){
                    $('.input-box').hide();
                    $('.kind').show();
                }else if($('#kind2').is(':checked')){
                    $('.input-box').hide();
                    $('.kind-overseas').show();
                }
            });
        });

        $(document).on('submit', frm, function () {
            const _kind = $("[name='kind']:checked").val();
            console.log(_kind);

            if(_kind == 'domestic'){
                if (isEmpty($("[name='name_kr']").val())) {
                    alert('Please enter Name');
                    $("[name='name_kr']").focus();
                    return false;
                }
                if (isEmpty($("[name='mobile']").val())) {
                    alert('Please enter Mobile');
                    $("[name='mobile']").focus();
                    return false;
                }
            }else{
                if ( isEmpty( $("[name='country']").val()) ) {
                    alert('Please select your country.');
                    $("[name='country']").focus();
                    return false;
                }
                if ( isEmpty( $("[name='first_name']").val()) ) {
                    alert('Please enter FirstName.');
                    $("[name='first_name']").focus();
                    return false;
                }
                if ( isEmpty( $("[name='last_name']").val()) ) {
                    alert('Please enter LastName.');
                    $("[name='last_name']").focus();
                    return false;
                }
            }


            callAjax(dataUrl, formSerialize(frm));
        });
    </script>
@endsection
