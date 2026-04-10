@php
$target_page_tit = $menu['sub'][$main_key][$sub_key]['name'];
$target_page_tit = str_replace('<br>',' ',$target_page_tit);
@endphp
<div class="page-tit-wrap">
    <h3 class="page-tit">{{ $target_page_tit ?? '' }}</h3>
</div>