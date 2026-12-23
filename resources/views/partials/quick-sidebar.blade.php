{{-- Floating Quick Contact Sidebar --}}
<aside id="floating-quick-sidebar" class="hidden lg:flex fixed right-0 top-1/2 -translate-y-1/2 z-50 flex-col items-end select-none transition-all duration-300" aria-label="Quick Contact Toolbar">
    {{-- Top 5 Action Buttons (Collapsible) --}}
    <div id="quick-sidebar-buttons" class="flex flex-col shadow-2xl rounded-tl-lg overflow-visible transition-all duration-300">
        {{-- 1. WhatsApp --}}
        <a href="{{ \whatsapp_link(\setting('whatsapp_number'), 'Hello, I would like to inquire about induction heating machinery.') }}" target="_blank" rel="noopener noreferrer"
           class="group relative w-11 h-11 sm:w-12 sm:h-12 bg-[#DDE3E8] text-[#477694] hover:bg-[#477694] hover:text-white flex items-center justify-center transition-all duration-200"
           aria-label="Contact on WhatsApp">
            <i class="fa-brands fa-whatsapp text-xl transition-transform group-hover:scale-110"></i>
            {{-- Tooltip --}}
            <span class="absolute right-full mr-3 px-3 py-1.5 bg-[#263746] text-white text-xs font-semibold rounded-md shadow-xl whitespace-nowrap opacity-0 group-hover:opacity-100 pointer-events-none transition-all duration-200 translate-x-2 group-hover:translate-x-0 z-50">
                WhatsApp Us
            </span>
        </a>

        {{-- 2. Email --}}
        <a href="{{ mail_link(setting('email', 'info@induheat.com')) }}"
           class="group relative w-11 h-11 sm:w-12 sm:h-12 bg-[#477694] text-white hover:bg-[#366787] flex items-center justify-center transition-all duration-200"
           aria-label="Send Email">
            <i class="fa-solid fa-envelope text-lg transition-transform group-hover:scale-110"></i>
            {{-- Tooltip --}}
            <span class="absolute right-full mr-3 px-3 py-1.5 bg-[#263746] text-white text-xs font-semibold rounded-md shadow-xl whitespace-nowrap opacity-0 group-hover:opacity-100 pointer-events-none transition-all duration-200 translate-x-2 group-hover:translate-x-0 z-50">
                {{ setting('email', 'info@induheat.com') }}
            </span>
        </a>

        {{-- 3. Phone --}}
        <a href="{{ tel_link(setting('phone', '+92 300 123 4567')) }}"
           class="group relative w-11 h-11 sm:w-12 sm:h-12 bg-[#DDE3E8] text-[#477694] hover:bg-[#477694] hover:text-white flex items-center justify-center transition-all duration-200"
           aria-label="Call Business Number">
            <i class="fa-solid fa-phone text-lg transition-transform group-hover:scale-110"></i>
            {{-- Tooltip --}}
            <span class="absolute right-full mr-3 px-3 py-1.5 bg-[#263746] text-white text-xs font-semibold rounded-md shadow-xl whitespace-nowrap opacity-0 group-hover:opacity-100 pointer-events-none transition-all duration-200 translate-x-2 group-hover:translate-x-0 z-50">
                {{ setting('phone', '+92 300 123 4567') }}
            </span>
        </a>

        {{-- 4. Message / Inquiry Form --}}
        <a href="{{ rtrim(route('home'), '/') }}/#quote"
           class="group relative w-11 h-11 sm:w-12 sm:h-12 bg-[#477694] text-white hover:bg-[#366787] flex items-center justify-center transition-all duration-200"
           aria-label="Leave a Message">
            <i class="fa-solid fa-file-pen text-lg transition-transform group-hover:scale-110"></i>
            {{-- Tooltip --}}
            <span class="absolute right-full mr-3 px-3 py-1.5 bg-[#263746] text-white text-xs font-semibold rounded-md shadow-xl whitespace-nowrap opacity-0 group-hover:opacity-100 pointer-events-none transition-all duration-200 translate-x-2 group-hover:translate-x-0 z-50">
                Send Inquiry
            </span>
        </a>

        {{-- 5. Back to Top --}}
        <button type="button" onclick="window.scrollTo({ top: 0, behavior: 'smooth' })"
                class="group relative w-11 h-11 sm:w-12 sm:h-12 bg-[#DDE3E8] text-[#477694] hover:bg-[#477694] hover:text-white flex flex-col items-center justify-center transition-all duration-200 focus:outline-none"
                aria-label="Back to top of page">
            <span class="w-4 h-0.5 bg-current mb-0.5 rounded-full"></span>
            <i class="fa-solid fa-arrow-up text-sm transition-transform group-hover:-translate-y-0.5"></i>
            {{-- Tooltip --}}
            <span class="absolute right-full mr-3 px-3 py-1.5 bg-[#263746] text-white text-xs font-semibold rounded-md shadow-xl whitespace-nowrap opacity-0 group-hover:opacity-100 pointer-events-none transition-all duration-200 translate-x-2 group-hover:translate-x-0 z-50">
                Back to Top
            </span>
        </button>
    </div>

    {{-- 6. Expand / Collapse Arrow Button (Always Visible) --}}
    <button type="button" onclick="toggleQuickSidebar()"
            class="group relative w-11 h-11 sm:w-12 sm:h-12 bg-[#477694] text-white hover:bg-[#263746] flex items-center justify-center shadow-2xl rounded-bl-lg transition-colors focus:outline-none"
            aria-label="Toggle Quick Contact Sidebar">
        <i id="sidebar-toggle-icon" class="fa-solid fa-chevron-right text-base transition-transform duration-300"></i>
        {{-- Tooltip --}}
        <span id="sidebar-toggle-tip" class="absolute right-full mr-3 px-3 py-1.5 bg-[#263746] text-white text-xs font-semibold rounded-md shadow-xl whitespace-nowrap opacity-0 group-hover:opacity-100 pointer-events-none transition-all duration-200 translate-x-2 group-hover:translate-x-0 z-50">
            Collapse Sidebar
        </span>
    </button>
</aside>

{{-- Mobile Floating Quick Contact Toolbar (right-center) --}}
<aside id="mobile-quick-sidebar" class="lg:hidden fixed right-3 top-1/2 -translate-y-1/2 z-50 flex flex-col items-center select-none" aria-label="Quick Contact Toolbar">
    {{-- Action Buttons (Collapsible, collapsed by default) --}}
    <div id="mobile-quick-sidebar-buttons" class="flex flex-col items-center gap-2 mb-2 transition-all duration-300 translate-x-[150%] opacity-0 pointer-events-none">
        {{-- WhatsApp --}}
        <a href="{{ \whatsapp_link(\setting('whatsapp_number'), 'Hello, I would like to inquire about induction heating machinery.') }}" target="_blank" rel="noopener noreferrer"
           class="w-11 h-11 rounded-full bg-white text-[#25D366] border border-[#DDE3E8] shadow-lg flex items-center justify-center hover:bg-[#25D366] hover:text-white transition-colors"
           aria-label="Contact on WhatsApp">
            <i class="fa-brands fa-whatsapp text-xl"></i>
        </a>

        {{-- Call --}}
        <a href="{{ tel_link(setting('phone', '+92 300 123 4567')) }}"
           class="w-11 h-11 rounded-full bg-white text-[#477694] border border-[#DDE3E8] shadow-lg flex items-center justify-center hover:bg-[#477694] hover:text-white transition-colors"
           aria-label="Call Business Number">
            <i class="fa-solid fa-phone text-base"></i>
        </a>

        {{-- Email --}}
        <a href="{{ mail_link(setting('email', 'info@induheat.com')) }}"
           class="w-11 h-11 rounded-full bg-white text-[#477694] border border-[#DDE3E8] shadow-lg flex items-center justify-center hover:bg-[#477694] hover:text-white transition-colors"
           aria-label="Send Email">
            <i class="fa-solid fa-envelope text-base"></i>
        </a>

        {{-- Inquiry Form --}}
        <a href="{{ rtrim(route('home'), '/') }}/#quote"
           class="w-11 h-11 rounded-full bg-white text-[#477694] border border-[#DDE3E8] shadow-lg flex items-center justify-center hover:bg-[#477694] hover:text-white transition-colors"
           aria-label="Leave a Message">
            <i class="fa-solid fa-file-pen text-base"></i>
        </a>
    </div>

    {{-- Toggle Button (Always Visible) --}}
    <button type="button" onclick="toggleMobileQuickSidebar()"
            class="w-12 h-12 rounded-full bg-[#477694] text-white shadow-xl flex items-center justify-center hover:bg-[#263746] transition-colors focus:outline-none"
            aria-label="Toggle quick contact toolbar" aria-controls="mobile-quick-sidebar-buttons" aria-expanded="false" id="mobile-sidebar-toggle-btn">
        <i id="mobile-sidebar-toggle-icon" class="fa-solid fa-comment-dots text-base transition-transform duration-300"></i>
    </button>
</aside>

<script>
    function toggleQuickSidebar() {
        const btnBox = document.getElementById('quick-sidebar-buttons');
        const icon = document.getElementById('sidebar-toggle-icon');
        const tip = document.getElementById('sidebar-toggle-tip');
        
        if (!btnBox || !icon) return;

        const isHidden = btnBox.classList.contains('translate-x-full');

        if (isHidden) {
            // Expand
            btnBox.classList.remove('translate-x-full', 'opacity-0', 'pointer-events-none');
            icon.className = 'fa-solid fa-chevron-right text-base transition-transform duration-300';
            if (tip) tip.textContent = 'Collapse Sidebar';
            localStorage.setItem('quick_sidebar_hidden', '0');
        } else {
            // Collapse
            btnBox.classList.add('translate-x-full', 'opacity-0', 'pointer-events-none');
            icon.className = 'fa-solid fa-chevron-left text-base transition-transform duration-300';
            if (tip) tip.textContent = 'Expand Sidebar';
            localStorage.setItem('quick_sidebar_hidden', '1');
        }
    }

    // Restore state from previous preference if saved
    document.addEventListener('DOMContentLoaded', () => {
        if (localStorage.getItem('quick_sidebar_hidden') === '1') {
            const btnBox = document.getElementById('quick-sidebar-buttons');
            const icon = document.getElementById('sidebar-toggle-icon');
            const tip = document.getElementById('sidebar-toggle-tip');
            if (btnBox && icon) {
                btnBox.classList.add('translate-x-full', 'opacity-0', 'pointer-events-none');
                icon.className = 'fa-solid fa-chevron-left text-base';
                if (tip) tip.textContent = 'Expand Sidebar';
            }
        }
    });

    // Mobile floating toolbar toggle (collapsed by default)
    function toggleMobileQuickSidebar() {
        const box = document.getElementById('mobile-quick-sidebar-buttons');
        const icon = document.getElementById('mobile-sidebar-toggle-icon');
        const btn = document.getElementById('mobile-sidebar-toggle-btn');
        if (!box || !icon) return;

        const isHidden = box.classList.contains('pointer-events-none');

        if (isHidden) {
            // Expand
            box.classList.remove('translate-x-[150%]', 'opacity-0', 'pointer-events-none');
            icon.className = 'fa-solid fa-xmark text-base transition-transform duration-300';
            if (btn) btn.setAttribute('aria-expanded', 'true');
            localStorage.setItem('mobile_quick_sidebar_open', '1');
        } else {
            // Collapse
            box.classList.add('translate-x-[150%]', 'opacity-0', 'pointer-events-none');
            icon.className = 'fa-solid fa-comment-dots text-base transition-transform duration-300';
            if (btn) btn.setAttribute('aria-expanded', 'false');
            localStorage.setItem('mobile_quick_sidebar_open', '0');
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        if (localStorage.getItem('mobile_quick_sidebar_open') === '1') {
            const box = document.getElementById('mobile-quick-sidebar-buttons');
            const icon = document.getElementById('mobile-sidebar-toggle-icon');
            const btn = document.getElementById('mobile-sidebar-toggle-btn');
            if (box && icon) {
                box.classList.remove('translate-x-[150%]', 'opacity-0', 'pointer-events-none');
                icon.className = 'fa-solid fa-xmark text-base';
                if (btn) btn.setAttribute('aria-expanded', 'true');
            }
        }
    });
</script>
