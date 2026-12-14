@php
    $ilmFlash = [
        'success' => session('success'),
        'error' => session('error') ?? session('Error'),
        'warning' => session('warning'),
        'info' => session('info'),
        'errors' => isset($errors) ? $errors->all() : [],
    ];
@endphp
<script type="application/json" id="ilm-flash">@json($ilmFlash)</script>
