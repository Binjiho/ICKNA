@extends('layouts.popup-layout')

@section('addStyle')
@endsection

@section('contents')
    <div class="write-form-wrap" style="font-size:14px;">
        <form id="register-frm" action="" method="post" onsubmit="" data-sid="{{ !empty($abs->sid) ? $abs->sid : '' }}" data-case="abstract-modify">
            <fieldset>
                @include("abstract.form.preview-frm")

                <div class="btn-wrap text-center">
                    <a href="javascript:self.close();" class="btn btn-type1 color-type4">Cancel</a>
                </div>
            </fieldset>
        </form>
    </div>
@endsection

@section('addScript')
    <script>
        const form = '#register-frm';
        const dataUrl = '{{ route('abstracts.data') }}';

        //캡챠
        $(document).on('keyup', '#captcha_input', function() {
            const _captcha_input = $(this).val();
            callNoneSpinnerAjax(dataUrl, {
                'case': 'captcha-compare',
                'captcha_input': _captcha_input,
            });
        });

        const boardSubmit = () => {

            let ajaxData = newFormData(form);

            if( $(".tinymce").length > 0 ){
                ajaxData.append('purpose', tinymce.get('purpose').getContent());
                ajaxData.append('methods', tinymce.get('methods').getContent());
                ajaxData.append('results', tinymce.get('results').getContent());
                ajaxData.append('conclusion', tinymce.get('conclusion').getContent());
            }
            callMultiAjax(dataUrl, ajaxData);
        }
    </script>

@endsection
