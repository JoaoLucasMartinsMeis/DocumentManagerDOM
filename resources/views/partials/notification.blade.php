@if(session('success'))
    <div class="notification-alert alert-success" id="notification">
        <div class="notification-content">
            <i class="fas fa-check-circle me-2"></i>
            <span>{{ session('success') }}</span>
            <button type="button" class="btn-close-notification" onclick="hideNotification()">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
@endif

@if(session('error'))
    <div class="notification-alert alert-danger" id="notification">
        <div class="notification-content">
            <i class="fas fa-exclamation-circle me-2"></i>
            <span>{{ session('error') }}</span>
            <button type="button" class="btn-close-notification" onclick="hideNotification()">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
@endif

<style>
    .notification-alert {
        position: fixed;
        top: 85px;
        right: 20px;
        padding: 15px 20px;
        border-radius: 10px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        z-index: 9999;
        max-width: 400px;
        animation: slideIn 0.3s ease;
        border-left: 4px solid;
        background-color: white;
    }

    .notification-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .btn-close-notification {
        background: none;
        border: none;
        color: inherit;
        cursor: pointer;
        margin-left: 15px;
        opacity: 0.7;
        transition: opacity 0.2s;
    }

    .btn-close-notification:hover {
        opacity: 1;
    }

    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }

        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    @keyframes fadeOut {
        from {
            opacity: 1;
            transform: translateX(0);
        }

        to {
            opacity: 0;
            transform: translateX(100%);
        }
    }
</style>

<script>
    function hideNotification() {
        const notification = document.getElementById('notification');
        if (notification) {
            notification.style.animation = 'fadeOut 0.3s ease forwards';
            setTimeout(() => notification.remove(), 300);
        }
    }

    // Auto-hide após 5 segundos
    document.addEventListener('DOMContentLoaded', function () {
        const notification = document.getElementById('notification');
        if (notification) {
            setTimeout(hideNotification, 5000);
        }
    });
</script>