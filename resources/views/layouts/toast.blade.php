<script>
    // 1. Alert kutularını ele geçiriyoruz
    window.alert = function(message) {
        showToast(message, 'info'); 
    };

    // 2. Bildirim (Toast) motoru
    function showToast(message, type = 'info') {
        const toast = document.createElement('div');
        let bgColor = 'bg-blue-600'; 
        let icon = 'fa-info-circle';
        
        if (type === 'success') { bgColor = 'bg-emerald-500'; icon = 'fa-check-circle'; }
        else if (type === 'error') { bgColor = 'bg-rose-500'; icon = 'fa-exclamation-circle'; }
        else if (type === 'warning') { bgColor = 'bg-amber-500'; icon = 'fa-exclamation-triangle'; }

        // Tailwind bu sınıfları .blade.php içinde gördüğü için artık silmeyecek!
        toast.className = `fixed top-5 right-5 z-[9999] flex items-center gap-3 px-6 py-4 rounded-xl shadow-2xl text-white font-bold transition-all duration-500 transform translate-x-full ${bgColor}`;
        toast.innerHTML = `<i class="fas ${icon} text-xl"></i> <span>${message}</span>`;
        document.body.appendChild(toast);

        setTimeout(() => { toast.classList.remove('translate-x-full'); }, 10);
        setTimeout(() => { 
            toast.classList.add('translate-x-full');
            setTimeout(() => { toast.remove(); }, 500); 
        }, 3000);
    }
</script>