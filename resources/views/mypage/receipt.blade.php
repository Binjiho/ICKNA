@extends('layouts.popup-layout')

@section('addStyle')
    <style>
        * {
            -webkit-print-color-adjust:exact;
        }
        html, body{
            -webkit-print-color-adjust:exact;
        }

        @page{
            size: A4;
            margin: 0;
        }

        @media print{
            * {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            html, body{
                width: 210mm;
                height: 297mm;
            }
            .btn-wrap{
                display: none;
            }
        }
    </style>
@endsection

@section('contents')
    <table style="width:650px;max-width:650px;margin: 0 auto;padding:0;border:1px solid #ddd;border-collapse: collapse;border-spacing:0;box-sizing:border-box;letter-spacing: -0.02em;">
        <tbody>
        <tr>
            <td style="padding: 0;text-align: center;text-align: center;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 20px;color: #050505;">
                <img src="{{ env("APP_URL") }}/assets/image/mail/mail_header.jpg" alt="ICKNA 2026 International Congress The Korean Neurological Association" />
            </td>
        </tr>
        <tr>
            <td style="padding: 30px 30px 60px;font-size: 26px;line-height: 1.7;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;box-sizing:border-box;">
                <table style="width: 100%;border-collapse: collapse;border-spacing: 0;">
                    <tbody>
                    <tr>
                        <th scope="col" style="font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 35px;font-weight: 700;line-height: 1.2;text-align: center;">
                            REGISTRATION RECEIPT
                        </th>
                    </tr>
                    <tr>
                        <td style="padding-top: 20px;padding-bottom: 10px;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 15px;line-height: 1.5;">
                            We have duly received the amount below as the registration fee for the International Congress The Korean Neurological Association (ICKNA 2026).
                        </td>
                    </tr>
                    <tr>
                        <td style="padding-top: 20px;padding-bottom: 10px;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 17px;font-weight: bold;line-height: 1.5;">
                            Personal Information
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <table style="width: 100%;border-collapse: collapse;border-spacing: 0;">
                                <colgroup>
                                    <col style="width: 195px;">
                                    <col style="width: 350px;">
                                </colgroup>
                                <tr>
                                    <th scope="row" style="padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 14px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                        Name
                                    </th>
                                    <td style="padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 14px;color: #444444;line-height: 1.3">
                                        {{ $reg->user->first_name ?? '' }} {{ $reg->user->last_name ?? '' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row" style="padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 14px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                        Country
                                    </th>
                                    <td style="padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 14px;color: #444444;line-height: 1.3">
                                        {{ $userConfig['country_kr'][$reg->user->country ?? '']['cn'] ?? '' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row" style="padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 14px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                        Affiliation
                                    </th>
                                    <td style="padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 14px;color: #444444;line-height: 1.3">
                                        @if( ($reg->price_unit ?? '') == 'domestic')
                                            {{ $reg->user->sosok_en ?? '' }}
                                        @else
                                            {{ $reg->user->affiliation ?? '' }}
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding-top: 30px;padding-bottom: 10px;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 17px;font-weight: bold;line-height: 1.5;">
                            Registration Information
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <table style="width: 100%;border-collapse: collapse;border-spacing: 0;">
                                <colgroup>
                                    <col style="width: 195px;">
                                    <col style="width: 350px;">
                                </colgroup>
                                <tr>
                                    <th scope="row" style="padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 14px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                        Registration No.
                                    </th>
                                    <td style="padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 14px;color: #444444;line-height: 1.3">
                                        {{ $reg->reg_num ?? '' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row" style="padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 14px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                        Category
                                    </th>
                                    <td style="padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 14px;color: #444444;line-height: 1.3">
                                        {{ $registrationConfig['category'][$reg->price_unit ?? ''][$reg->category ?? ''] ?? '' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row" style="padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 14px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                        Total Amount
                                    </th>
                                    <td style="padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 14px;color: #444444;line-height: 1.3">
                                        @php
                                            if(!empty($reg->sid)){
                                                $total_price_text = $registrationConfig['price_unit'][$reg->price_unit ?? ''] ?? '';
                                                $total_price_text .= " ". number_format($reg->tot_price ?? 0);

                                                if($reg->tot_price < 1){
                                                    $total_price_text = "Free";
                                                }
                                            }
                                        @endphp

                                        {{ $total_price_text ?? '' }}
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding-top: 30px; padding-bottom: 20px;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 20px;font-weight: bold;text-align: center;line-height: 1.5;">
                            November 26(Thu.) – 27(Fri.), 2026
                        </td>
                    </tr>
                    <tr>
                        <td style="padding-top: 40px;text-align: center;">
                            <img src="/assets/image/common/img_header.png" alt="ICKNA 2026 International Congress The Korean Neurological Association">
                        </td>
                    </tr>
                    </tbody>
                </table>
            </td>
        </tr>
        </tbody>
    </table>

    <div class="btn-wrap text-center">
        <a href="#n" class="btn btn-type1 color-type4" onclick="self.close();">닫기</a>
        <button type="button" class="btn btn-type1 color-type1" onclick="goPrint();">인쇄</button>
    </div>
@endsection

@section('addScript')
    <script>
        function goPrint() {
            window.print();
        }
    </script>
@endsection
