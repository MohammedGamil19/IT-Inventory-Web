<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        @include('layouts.navigation')

        @isset($header)
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <main>
            {{ $slot }}
        </main>
    </div>

    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999">
        <div id="globalToast" class="toast align-items-center text-white bg-success border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-check-circle me-2"></i>
                    <span id="globalToastMessage"></span>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    @livewireScripts

   <script>
    function showNotification(message) {
        const toastEl = document.getElementById('globalToast');
        const messageSpan = document.getElementById('globalToastMessage');
        
        if (toastEl && messageSpan) {
            messageSpan.innerText = message;
            const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
            toast.show();
        } else {
            console.error("Toast elements not found in the DOM");
        }
    }

    document.addEventListener('livewire:init', () => {
        Livewire.on('show-toast', (event) => {
            console.log('Toast Event Received:', event);
            
            
            c   onst message = event.message || (Array.isArray(event) && event[0].message);
            
            if (message) {
                showNotification(message);
            }
        });
    });

    @if(session('success'))
        showNotification("{{ session('success') }}");
    @endif
</script>
</body>