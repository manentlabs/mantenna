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
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
	<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


</head>
<body>

	<!-- Main Content Area -->
    <div class="wrapper">
        @yield('content')
    </div>
	<br>
	
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // ========== Toggle Children Rows ==========
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('toggle-icon')) {
            const parentId = e.target.getAttribute('data-parent-id');
            const childRows = document.querySelectorAll(`tr.child-row[data-parent-id="${parentId}"]`);
            
            // Toggle visibility
            childRows.forEach(function(row) {
                row.classList.toggle('hidden');
            });
            
            // Rotate icon
            if (e.target.classList.contains('bi-chevron-right')) {
                e.target.classList.remove('bi-chevron-right');
                e.target.classList.add('bi-chevron-down');
            } else {
                e.target.classList.remove('bi-chevron-down');
                e.target.classList.add('bi-chevron-right');
            }
        }
    });
    
    // ========== Search Functionality ==========
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const searchValue = this.value.toLowerCase();
            const tableRows = document.querySelectorAll('#akunTable tbody tr');
            
            tableRows.forEach(function(row) {
                const kodeAkun = row.cells[1]?.textContent.toLowerCase() || '';
                const namaAkun = row.cells[2]?.textContent.toLowerCase() || '';
                
                if (kodeAkun.includes(searchValue) || namaAkun.includes(searchValue)) {
                    row.style.display = '';
                    
                    // Show parent if child matches
                    const parentId = row.getAttribute('data-parent-id');
                    if (parentId) {
                        const parentRow = document.querySelector(`tr[data-id="${parentId}"]`);
                        if (parentRow) {
                            parentRow.style.display = '';
                            // Expand to show matched child
                            row.classList.remove('hidden');
                        }
                    }
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const kecamatanSelect = document.getElementById('kecamatan');
    const desaSelect = document.getElementById('desa');

    // AMAN: tidak tergantung variabel controller
    const oldDesa = "{{ old('desa') }}";

    if (!kecamatanSelect || !desaSelect) return;

    function loadDesa(kecamatanNama, selectedDesa = "") {
        if (!kecamatanNama) {
            desaSelect.innerHTML = '<option value="">-- Pilih Desa --</option>';
            desaSelect.disabled = true;
            return;
        }

        desaSelect.innerHTML = '<option value="">Sedang memuat...</option>';
        desaSelect.disabled = true;

        const apiUrl = `{{ url('get-desa') }}/${encodeURIComponent(kecamatanNama)}`;

        fetch(apiUrl)
            .then(res => {
                if (!res.ok) throw new Error('Server error');
                return res.json();
            })
            .then(data => {
                desaSelect.innerHTML = '<option value="">-- Pilih Desa --</option>';

                if (data.length === 0) {
                    desaSelect.innerHTML = '<option value="">Data tidak ditemukan</option>';
                    return;
                }

                data.forEach(item => {
                    const option = document.createElement('option');
                    option.value = item.desa;
                    option.textContent = item.desa;

                    if (selectedDesa && item.desa === selectedDesa) {
                        option.selected = true;
                    }

                    desaSelect.appendChild(option);
                });

                desaSelect.disabled = false;
            })
            .catch(err => {
                console.error(err);
                desaSelect.innerHTML = '<option value="">Gagal memuat data</option>';
            });
    }

    kecamatanSelect.addEventListener('change', function () {
        loadDesa(this.value);
    });

    // Auto-load saat edit / validation error
    if (kecamatanSelect.value) {
        loadDesa(kecamatanSelect.value, oldDesa);
    }
});
</script>

</body>
</html>
