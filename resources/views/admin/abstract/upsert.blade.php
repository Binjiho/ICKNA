@extends('layouts.popup-layout')

@section('addStyle')
@endsection

@section('contents')
    <article class="sub-contents">
        <div class="page-tit-wrap inner-layer">
            <h3 class="page-tit">Abstract Submission</h3>
        </div>
        <div class="sub-conbox abs-write-conbox inner-layer">
            <div class="m-hide">
                <div class="write-form-wrap">
                    <form action="" method="post" id="register-frm" enctype="multipart/form-data" data-case="regist-modify" data-sid="{{ !empty($abs) ? $abs->sid : 0 }}">
                        <input type="hidden" name="round" value="{{ !empty($abs) ? $abs->round : $round }}" readonly>
                        <input type="hidden" name="lang" value="{{ !empty($abs) ? $abs->lang : $lang }}" readonly>
                        <input type="hidden" name="mode" value="modify" readonly>

                        @include("abstract.form.reg-frm")

                        <div class="btn-wrap text-center">
                            <a href="javascript:self.close();" class="btn btn-type1 color-type1 cancle">Cancel</a>
                            <button type="submit" class="btn btn-type1 color-type4">Modify</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="m-show">
                <div class="only-pc-wrap">
                    <img src="/assets/image/sub/ic_pconly.png" alt="">
                    <p>Only available on the PC</p>
                </div>
            </div>
        </div>
    </article>
@endsection

@section('addScript')
    <script>
        const form = '#register-frm';
        const dataUrl = '{{ route('abstracts.data') }}';

        const boardSubmit = () => {
            let ajaxData = newFormData(form);

            callMultiAjax(dataUrl, ajaxData);
        }

    </script>

    @yield('reg-script')
@endsection
