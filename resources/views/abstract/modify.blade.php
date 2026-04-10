@extends('layouts.web-layout')

@section('addStyle')
@endsection

@section('contents')
    <article class="sub-contents">
        <div class="page-tit-wrap inner-layer">
            <h3 class="page-tit">Abstract Submission</h3>
        </div>
        <div class="sub-conbox abs-write-conbox inner-layer">
            <div class="info-box text-center">
                <span>Abstract Submission deadline : <strong class="text-pink2">by {{ $formatted ?? '' }}</strong></span>
            </div>
            <div class="m-hide">
                <div class="line-box">
                    <p class="text-red text-right">(* Indicates Required Field)</p>
                    <ul class="list-type list-type-dot color-type-blue mt-10">
                        <li>Submitter is responsible for typing errors.</li>
                        <li>The abstract must not exceed <span class="text-red">300</span> words. Please do not include title, author, or Affiliation information in the abstract.</li>
                        <li>The character count only includes text in the BODY (Background & Objective, methods, results and conclusions) of your abstract.</li>
                    </ul>
                </div>

                <div class="write-form-wrap">
                    <form action="" method="post" id="register-frm" enctype="multipart/form-data" data-case="regist-{{ !empty($abs) ? 'update' : 'create' }}" data-sid="{{ !empty($abs) ? $abs->sid : 0 }}">
                        <input type="hidden" name="round" value="{{ !empty($abs) ? $abs->round : $round }}" readonly>
                        <input type="hidden" name="lang" value="{{ !empty($abs) ? $abs->lang : $lang }}" readonly>
                        <input type="hidden" name="mode" value="modify" readonly>

                        @include("abstract.form.reg-frm")

                        <div class="btn-wrap text-center">
                            <a href="javascript:;" class="btn btn-type1 color-type1 cancle">Cancel</a>
                            <button type="submit" class="btn btn-type1 color-type4">Save &amp; Preview</button>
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

        $(document).on('click','.cancle', function(){
            if (confirm("Are you sure you want to cancel the abstract submission? All entered information will be cleared.")){
                location.href="{{ route('abstract.guideline') }}";
            }
        });
    </script>

    @yield('reg-script')
@endsection
