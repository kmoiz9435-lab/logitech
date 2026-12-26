
<aside id="quick-contact-sidebar" class="fixed right-3 lg:right-5 top-1/2 -translate-y-1/2 z-50 flex flex-col items-center select-none" aria-label="Quick Contact Toolbar">
    
    <div id="quick-contact-buttons" class="flex flex-col items-center gap-2 mb-2 transition-all duration-300 translate-x-[150%] opacity-0 pointer-events-none">
        
        <button type="button" onclick="window.scrollTo({ top: 0, behavior: 'smooth' })"
                class="hidden lg:flex w-11 h-11 rounded-full bg-white text-[#477694] border border-[#DDE3E8] shadow-lg items-center justify-center hover:bg-[#477694] hover:text-white transition-colors"
                title="Back to Top" aria-label="Back to top of page">
            <i class="fa-solid fa-arrow-up text-base"></i>
        </button>

        
        <a href="<?php echo e(tel_link(setting('phone', '+92 300 123 4567'))); ?>"
           class="w-11 h-11 rounded-full bg-white text-[#477694] border border-[#DDE3E8] shadow-lg flex items-center justify-center hover:bg-[#477694] hover:text-white transition-colors"
           title="Call <?php echo e(setting('phone', '+92 300 123 4567')); ?>" aria-label="Call Business Number">
            <i class="fa-solid fa-phone text-base"></i>
        </a>

        
        <a href="<?php echo e(mail_link(setting('email', 'info@induheat.com'))); ?>"
           class="w-11 h-11 rounded-full bg-white text-[#477694] border border-[#DDE3E8] shadow-lg flex items-center justify-center hover:bg-[#477694] hover:text-white transition-colors"
           title="<?php echo e(setting('email', 'info@induheat.com')); ?>" aria-label="Send Email">
            <i class="fa-solid fa-envelope text-base"></i>
        </a>

        
        <a href="<?php echo e(rtrim(route('home'), '/')); ?>/#quote"
           class="w-11 h-11 rounded-full bg-white text-[#477694] border border-[#DDE3E8] shadow-lg flex items-center justify-center hover:bg-[#477694] hover:text-white transition-colors"
           title="Send Inquiry" aria-label="Leave a Message">
            <i class="fa-solid fa-file-pen text-base"></i>
        </a>
    </div>

    
    <a href="<?php echo e(\whatsapp_link(\setting('whatsapp_number'), 'Hello, I would like to inquire about induction heating machinery.')); ?>" target="_blank" rel="noopener noreferrer"
       class="w-12 h-12 mb-2 rounded-full bg-[#25D366] text-white border-2 border-white shadow-lg flex items-center justify-center hover:bg-[#1EBE5A] transition-colors"
       title="WhatsApp Us" aria-label="Contact on WhatsApp">
        <i class="fa-brands fa-whatsapp text-2xl"></i>
    </a>

    
    <button type="button" onclick="toggleQuickContactSidebar()"
            class="w-12 h-12 rounded-full bg-[#477694] text-white shadow-xl flex items-center justify-center hover:bg-[#263746] transition-colors focus:outline-none"
            title="Quick Contact" aria-label="Toggle quick contact toolbar" aria-controls="quick-contact-buttons" aria-expanded="false" id="quick-contact-toggle-btn">
        <i id="quick-contact-toggle-icon" class="fa-solid fa-comment-dots text-base transition-transform duration-300"></i>
    </button>
</aside>

<script>
    // Floating quick contact widget toggle (collapsed by default, shared by mobile & desktop)
    function toggleQuickContactSidebar() {
        const box = document.getElementById('quick-contact-buttons');
        const icon = document.getElementById('quick-contact-toggle-icon');
        const btn = document.getElementById('quick-contact-toggle-btn');
        if (!box || !icon) return;

        const isHidden = box.classList.contains('pointer-events-none');

        if (isHidden) {
            // Expand
            box.classList.remove('translate-x-[150%]', 'opacity-0', 'pointer-events-none');
            icon.className = 'fa-solid fa-xmark text-base transition-transform duration-300';
            if (btn) btn.setAttribute('aria-expanded', 'true');
            localStorage.setItem('quick_contact_open', '1');
        } else {
            // Collapse
            box.classList.add('translate-x-[150%]', 'opacity-0', 'pointer-events-none');
            icon.className = 'fa-solid fa-comment-dots text-base transition-transform duration-300';
            if (btn) btn.setAttribute('aria-expanded', 'false');
            localStorage.setItem('quick_contact_open', '0');
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        if (localStorage.getItem('quick_contact_open') === '1') {
            const box = document.getElementById('quick-contact-buttons');
            const icon = document.getElementById('quick-contact-toggle-icon');
            const btn = document.getElementById('quick-contact-toggle-btn');
            if (box && icon) {
                box.classList.remove('translate-x-[150%]', 'opacity-0', 'pointer-events-none');
                icon.className = 'fa-solid fa-xmark text-base';
                if (btn) btn.setAttribute('aria-expanded', 'true');
            }
        }
    });
</script>
<?php /**PATH C:\xampp\htdocs\website 2\resources\views/partials/quick-sidebar.blade.php ENDPATH**/ ?>