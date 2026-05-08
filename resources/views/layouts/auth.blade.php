@php
    $pengaturan = \App\Models\Pengaturan::first();
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pengaturan->nama_website ?? 'Sistem Pelaporan Keuangan Koperasi' }}</title>
		@if(!empty($pengaturan->logo_koperasi))
		<link rel="icon" type="image/png" href="{{ asset($pengaturan->logo_koperasi) }}">
		<link rel="shortcut icon" href="{{ asset($pengaturan->logo_koperasi) }}">
	@endif
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body>

<div class="auth-full-wrapper">
    @yield('content')
</div>

</body>
</html>
