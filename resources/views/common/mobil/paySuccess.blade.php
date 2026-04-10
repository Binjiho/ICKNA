<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script>
    if (window.opener && !window.opener.closed) {

        // 2. 부모 창의 jQuery를 이용해 안전하게 값 주입
        const $parentFrm = window.opener.$("#register-frm");

        if ($parentFrm.length > 0) {
            // 값 세팅
            $parentFrm.find("#tid").val("{{ $_REQUEST['tid'] }}");
            $parentFrm.find("#amount").val("{{ $_REQUEST['amount'] }}");

            // 3. onsubmit 속성 제거 (무한 루프 방지)
            // $parentFrm.attr('onsubmit', '');

            // 4. 부모 창의 폼 전송
            window.opener.paySubmit();

            // 5. 팝업 닫기
            window.close();
        } else {
            alert("부모 창의 폼을 찾을 수 없습니다.");
        }
    } else {
        alert("부모 창이 닫혀있습니다. 다시 시도해주세요.");
    }
</script>

</body>
</html>