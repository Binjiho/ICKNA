@extends('layouts.popup-layout')

@section('addStyle')
@endsection

@section('contents')
    <div class="write-form-wrap regist-form-wrap" style="font-size:14px;">
        <form id="register-frm" action="" method="post" onsubmit="" data-sid="{{ !empty($abs->sid) ? $abs->sid : '' }}" data-case="registration-modify">
            <fieldset>
                @if( ($reg->price_unit ?? '') == 'domestic')
                    @include("registration.form.preview_frm_domestic")
                @else
                    @include("registration.form.preview_frm_overseas")
                @endif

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
        const dataUrl = '{{ route('registration.data') }}';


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
