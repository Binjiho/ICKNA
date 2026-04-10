<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>ICKNA 2026</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
</head>
<body style="margin: 0;padding: 0;">
<table style="width:650px;max-width:650px;margin: 0 auto;padding:0;border:1px solid #ddd;border-collapse: collapse;border-spacing:0;box-sizing:border-box;letter-spacing: -0.02em;">
    <tbody>
    <tr>
        <td style="padding: 0;text-align: center;text-align: center;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 20px;color: #050505;">
            <img src="{{ env('APP_URL') }}/assets/image/mail/mail_header.jpg" alt="ICKNA 2026 International Congress The Korean Neurological Association" />
        </td>
    </tr>
    <tr>
        <td style="padding: 20px 0;text-align: center;text-align: center;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 20px;font-weight: bold;line-height: 1;color: #fff;background-color: #025AA4;">
            Confirmation Letter of Registration and Payment
        </td>
    </tr>
    <tr>
        <td style="padding: 30px 30px 60px;font-size: 26px;line-height: 1.7;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;box-sizing:border-box;">
            <table style="width: 100%;border-collapse: collapse;border-spacing: 0;">
                <tbody>
                <tr>
                    <th scope="col" style="font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 16px;font-weight: 700;line-height: 1.2;text-align: left;">
                        Dear {{ $reg->user->first_name ?? '' }} {{ $reg->user->last_name ?? '' }},
                    </th>
                </tr>
                <tr>
                    <td style="padding-top: 10px;padding-bottom: 20px;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 15px;line-height: 1.5;">
                        We confirm that your registration has been canceled and the refund has been processed.
                        <br><br>
                        Please note that it may take up to 7-10 business days for the amount to appear on your credit card or bank account, depending on the processing time of your card company or bank.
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
                                    Registration Date
                                </th>
                                <td style="padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 14px;color: #444444;line-height: 1.3">
                                    {{ substr($reg->complete_at,0,10) }}
                                </td>
                            </tr>
                            @if( ($reg->price_unit ?? '') == 'domestic')
                                <tr>
                                    <th scope="row" style="padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 14px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                        대한신경과학회 회원
                                    </th>
                                    <td style="padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 14px;color: #444444;line-height: 1.3">
                                        @if( ($reg->user_chk ?? '') == 'N')
                                            미인증
                                        @else
                                            인증완료 (<span style="color: #3C86BE;">{{ $reg->neuro_id ?? '' }}</span>)
                                        @endif
                                    </td>
                                </tr>
                            @endif
                            <tr>
                                <th scope="row" style="padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 14px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                    Category
                                </th>
                                <td style="padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 14px;color: #444444;line-height: 1.3">
                                    {{ $registrationConfig['category'][$reg->price_unit][$reg->category ?? ''] ?? '' }}
                                </td>
                            </tr>
                            <tr>
                                <th scope="row" style="padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 14px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                    Total Amount
                                </th>
                                <td style="padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 14px;color: #444444;line-height: 1.3">
                                    @php
                                        $total_price_text = $registrationConfig['price_unit'][$reg->price_unit ?? ''] ?? '';
                                        $total_price_text .= " ". number_format($reg->tot_price ?? 0);

                                        if($reg->tot_price < 1){
                                            $total_price_text = "Free";
                                        }
                                    @endphp
                                    {{ $total_price_text ?? '' }}
                                </td>
                            </tr>
                            @if( ($reg->tot_price ?? 0) > 0)
                                <tr>
                                    <th scope="row" style="padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 14px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                        Payment Method
                                    </th>
                                    <td style="padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 14px;color: #444444;line-height: 1.3">
                                        {{ $registrationConfig['pay_method'][$reg->pay_method ?? ''] ?? '' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row" style="padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 14px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                        Payment Status
                                    </th>
                                    <td style="padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 14px;color: #444444;line-height: 1.3">
                                        @if( ($reg->pay_status ?? '') == 'N' )
                                            <span style="color: #dc2525;">Payment needed</span>
                                        @else
                                            <span style="color: #3C86BE;">Completed</span>
                                        @endif
                                    </td>
                                </tr>

                                @if( ($reg->pay_method ?? '') == 'B')
                                    <tr>
                                        <th scope="row" style="padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 14px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                            Sender's Name
                                        </th>
                                        <td style="padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 14px;color: #444444;line-height: 1.3">
                                            {{ $reg->send_name ?? '' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row" style="padding: 10px 15px;background-color: #f4f4f4;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 14px;font-weight: 700;color: #000000;line-height: 1.3;text-align: left;">
                                            Remittance Date
                                        </th>
                                        <td style="padding: 10px 15px;border-top: 1px solid #dddddd;border-bottom: 1px solid #dddddd;border-left: 1px solid #dddddd;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 14px;color: #444444;line-height: 1.3">
                                            {{ $reg->send_date ?? '' }}
                                        </td>
                                    </tr>
                                @endif
                            @endif
                        </table>
                    </td>
                </tr>
                <tr>
                    <td style="padding-top: 10px;padding-bottom: 20px;font-family: 'Malgun Gothic', '맑은고딕', '돋움', 'dotum', sans-serif;font-size: 15px;line-height: 1.5;">
                        Should you have any questions, please contact at <a href="mailto:info@ickna.or.kr">info@ickna.or.kr</a>.
                        <br>
                        Thank you.
                    </td>
                </tr>
                <tr>
                    <td style="padding-top: 40px;text-align: center;">
                        <a href="{{ env('APP_URL') }}/" target="_blank"><img src="{{ env('APP_URL') }}/assets/image/mail/btn_mail_home.jpg" alt="Go to ICKNA 2026 Website"></a>
                    </td>
                </tr>
                </tbody>
            </table>
        </td>
    </tr>
    <tr>
        <td>
            <img src="{{ env('APP_URL') }}/assets/image/mail/mail_footer.jpg" alt="ICKNA 2026 Republic of Korean Neurological Association (KNA) Address. [03163] #1111 Daeil Building, 43 Insa-dong, Jongno-gu, Seoul (1111 Insa-dong-gil 12, Jongno-gu) TEL. +82-2-737-6530  |  E-MAIL. info@ickna.or.kr COPYRIGHTⓒ ICKNA2026. All Rights Reserved." style="display: inline-block;border:0 none;vertical-align: top;" />
        </td>
    </tr>
    </tbody>
</table>
</body>
</html>