<!DOCTYPE html>
<html lang="en">
<head>
    
    <link rel="stylesheet" href="{{ asset('adminlte/plugins/toastr/toastr.min.css') }}">

    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>

    <meta charset="UTF-8">
    <title>IT Inventory System</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">

    <!-- AdminLTE -->
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">

    @yield('styles')
    @livewireStyles
</head>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed">
<div class="wrapper">

    {{-- Navbar --}}
    @include('partials.navbar')

    {{-- Sidebar --}}
    @include('partials.sidebar')

    {{-- Main Content --}}
    <div class="content-wrapper p-4">
        @yield('content')
    </div>

</div>

<!-- REQUIRED SCRIPTS -->
<script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>

<!-- Select2 JS (must be after jQuery) -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- ChartJS (AdminLTE compatible) -->
<script src="{{ asset('adminlte/plugins/chart.js/Chart.min.js') }}"></script>

{{-- Page-specific scripts (charts, etc.) --}}
@yield('scripts')
@livewireScripts

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const flash = document.getElementById('flash-message');

        if (flash) {
            setTimeout(() => {
                flash.classList.remove('show');
                flash.classList.add('fade');

                setTimeout(() => {
                    flash.remove();
                }, 500);
            }, 2000);
        }
    });
</script>
<script src="{{ asset('adminlte/plugins/toastr/toastr.min.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    toastr.options = {
        closeButton: true,
        progressBar: true,
        timeOut: 2000,
        extendedTimeOut: 500,
        positionClass: 'toast-top-right',
        showDuration: 300,
        hideDuration: 300,
        showMethod: 'fadeIn',
        hideMethod: 'fadeOut'
    };

    @if(session('success'))
        toastr.success("{{ session('success') }}");
    @endif

    @if(session('error'))
        toastr.error("{{ session('error') }}");
    @endif

    @if(session('warning'))
        toastr.warning("{{ session('warning') }}");
    @endif

    @if(session('info'))
        toastr.info("{{ session('info') }}");
    @endif

});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    document.addEventListener('click', function (e) {
        const button = e.target.closest('[data-confirm-delete]');
        if (!button) return;

        e.preventDefault();

        const form = button.closest('form');

        Swal.fire({
            title: 'Are you sure?',
            text: 'This asset will be permanently deleted.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it',
            cancelButtonText: 'Cancel',
            reverseButtons: true,
            focusCancel: true
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });

});
</script>

<script>
document.addEventListener('click', function (e) {

    /* =========================
       EDIT ASSET MODAL
    ========================== */
    const editBtn = e.target.closest('[data-edit-asset]');
    if (editBtn) {
        const assetId = editBtn.dataset.editAsset;

        Swal.fire({
            title: 'Edit Asset',
            html: '<div class="text-center p-3">Loading...</div>',
            width: 700,
            showConfirmButton: false,
            showCloseButton: true,
            didOpen: () => {
                fetch(`/assets/${assetId}/edit`)
                    .then(res => res.text())
                    .then(html => {
                        Swal.getHtmlContainer().innerHTML = html;
                    });
            }
        });
    }

    /* =========================
       ASSET HISTORY MODAL
    ========================== */
    const historyBtn = e.target.closest('[data-history-asset]');
    if (historyBtn) {
        const assetId = historyBtn.dataset.historyAsset;

        Swal.fire({
            title: 'Asset History',
            html: '<div class="text-center p-3">Loading...</div>',
            width: 700,
            showConfirmButton: false,
            showCloseButton: true,
            didOpen: () => {
                fetch(`/assets/${assetId}/logs`)
                    .then(res => res.text())
                    .then(html => {
                        Swal.getHtmlContainer().innerHTML = html;
                    });
            }
        });
    }

});
</script>

@livewireScripts
</body>
</html>