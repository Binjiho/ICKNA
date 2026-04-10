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

@if($code != '0000')
    <script>
        alert('결제가 취소되었습니다.');
        opener.location.reload();
        window.close();
    </script>
@else
    <section>
        <h1>결제 실패</h1>
        <p>{{ $message }}</p>
        <span>에러코드: {{ $code }}</span>
    </section>
@endif

</body>
</html>

