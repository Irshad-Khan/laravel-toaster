@if(session()->has('toasts'))
    @php
        $toasts = session('toasts');
        $defaultConfig = [
            'position' => config('toaster.position', 'top-right'),
            'timeout' => config('toaster.timeout', 3000),
            'animation' => config('toaster.animation', 'fade'),
        ];
    @endphp

    <script>
        // Store toasts globally for JavaScript access
        window.TOASTS = @json($toasts);
        window.TOASTER_CONFIG = @json($defaultConfig);

        // Toast renderer function
        function renderToasts() {
            const toasts = window.TOASTS || [];
            const config = window.TOASTER_CONFIG || {};

            toasts.forEach(function(toast, index) {
                // Simple alert for demo - replace with your preferred toast library
                // You can integrate with Toastr, SweetAlert, or custom CSS toasts
                
                console.log('Toast:', toast);
                
                // Basic alert implementation (you'll want to replace this)
                const alertMessage = `[${toast.type.toUpperCase()}] ${toast.message}`;
                
                // Show toast based on type using console (for demo)
                switch(toast.type) {
                    case 'success':
                        console.log('%c' + alertMessage, 'color: green; font-weight: bold;');
                        break;
                    case 'error':
                        console.error('%c' + alertMessage, 'color: red; font-weight: bold;');
                        break;
                    case 'warning':
                        console.warn('%c' + alertMessage, 'color: orange; font-weight: bold;');
                        break;
                    case 'info':
                        console.info('%c' + alertMessage, 'color: blue; font-weight: bold;');
                        break;
                    default:
                        console.log(alertMessage);
                }

                // Simple alert fallback (comment this out in production)
                // alert(alertMessage);
            });

            // Clear toasts after rendering
            window.TOASTS = [];
        }

        // Auto-render when DOM is ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', renderToasts);
        } else {
            renderToasts();
        }

        // Make renderToasts available globally for manual triggering
        window.renderToasts = renderToasts;

        // Example: Simple CSS-based toast implementation
        // Uncomment this section and add the CSS to your app for basic toasts
        /*
        function createSimpleToast(toast) {
            const toastEl = document.createElement('div');
            toastEl.className = `toaster-toast toaster-${toast.type}`;
            toastEl.innerHTML = `
                <div class="toaster-message">${toast.message}</div>
                <button class="toaster-close" onclick="this.parentElement.remove()">×</button>
            `;
            
            // Apply styles
            Object.assign(toastEl.style, {
                position: 'fixed',
                padding: '12px 16px',
                borderRadius: '4px',
                color: 'white',
                fontWeight: '500',
                zIndex: '9999',
                minWidth: '300px',
                maxWidth: '500px',
                boxShadow: '0 4px 6px rgba(0, 0, 0, 0.1)',
                display: 'flex',
                justifyContent: 'space-between',
                alignItems: 'center',
                opacity: '0',
                transform: 'translateY(-20px)',
                transition: 'all 0.3s ease'
            });

            // Set position based on config
            const positions = {
                'top-right': { top: '20px', right: '20px' },
                'top-left': { top: '20px', left: '20px' },
                'bottom-right': { bottom: '20px', right: '20px' },
                'bottom-left': { bottom: '20px', left: '20px' },
                'top-center': { top: '20px', left: '50%', transform: 'translateX(-50%)' },
                'bottom-center': { bottom: '20px', left: '50%', transform: 'translateX(-50%)' }
            };
            
            const position = positions[config.position] || positions['top-right'];
            Object.assign(toastEl.style, position);

            // Set background color based on type
            const colors = {
                success: '#10b981',
                error: '#ef4444',
                warning: '#f59e0b',
                info: '#3b82f6'
            };
            toastEl.style.backgroundColor = colors[toast.type] || colors.info;

            // Add to DOM
            document.body.appendChild(toastEl);

            // Animate in
            setTimeout(() => {
                toastEl.style.opacity = '1';
                toastEl.style.transform = position.transform ? position.transform : 'translateY(0)';
            }, 10);

            // Auto remove
            const timeout = toast.options.timeout || config.timeout || 3000;
            setTimeout(() => {
                toastEl.style.opacity = '0';
                toastEl.style.transform = 'translateY(-20px)';
                setTimeout(() => {
                    if (toastEl.parentElement) {
                        toastEl.parentElement.removeChild(toastEl);
                    }
                }, 300);
            }, timeout);
        }

        // Replace the renderToasts function to use simple toasts
        function renderToasts() {
            const toasts = window.TOASTS || [];
            toasts.forEach(createSimpleToast);
            window.TOASTS = [];
        }
        */
    </script>

    <!-- Example CSS for simple toasts (uncomment and add to your CSS) -->
    <!--
    <style>
    .toaster-toast {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }
    
    .toaster-close {
        background: none;
        border: none;
        color: white;
        font-size: 18px;
        cursor: pointer;
        padding: 0;
        margin-left: 12px;
        opacity: 0.8;
    }
    
    .toaster-close:hover {
        opacity: 1;
    }
    </style>
    -->
@endif
