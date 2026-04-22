            </main>
        </div>
    </div>
    
    <script src="<?= asset('js/main.js') ?>"></script>
    <script>
        // Show sidebar toggle on mobile
        if (window.innerWidth <= 1024) {
            document.getElementById('sidebarToggle').style.display = 'flex';
        }
        window.addEventListener('resize', function() {
            document.getElementById('sidebarToggle').style.display = 
                window.innerWidth <= 1024 ? 'flex' : 'none';
        });

        // User menu dropdown toggle
        (function() {
            const userMenu = document.querySelector('.user-menu');
            const userMenuTrigger = document.querySelector('.user-menu-trigger');
            const userMenuDropdown = document.querySelector('.user-menu-dropdown');

            if (!userMenu || !userMenuTrigger || !userMenuDropdown) return;

            // Toggle dropdown on trigger click
            userMenuTrigger.addEventListener('click', function(e) {
                e.stopPropagation();
                userMenuDropdown.classList.toggle('active');
            });

            // Prevent dropdown from closing when clicking inside it (except for links)
            userMenuDropdown.addEventListener('click', function(e) {
                // If it's a link, let it navigate
                if (e.target.tagName === 'A') {
                    return;
                }
                e.stopPropagation();
            });

            // Close dropdown when clicking outside the entire menu
            document.addEventListener('click', function(e) {
                // If click is outside the user-menu, close the dropdown
                if (!userMenu.contains(e.target)) {
                    userMenuDropdown.classList.remove('active');
                }
            });

            // Also close on Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    userMenuDropdown.classList.remove('active');
                }
            });
        })();
    
        // Styled confirm modal for forms with data-confirm
        (function(){
            // Inject modal markup
            const modalHtml = `
            <div id="confirmModal" class="confirm-modal" aria-hidden="true">
                <div class="confirm-modal-backdrop"></div>
                <div class="confirm-modal-panel" role="dialog" aria-modal="true">
                    <div class="confirm-modal-body">
                        <p id="confirmModalMessage">Are you sure?</p>
                    </div>
                    <div class="confirm-modal-actions">
                        <button id="confirmModalCancel" class="btn btn-outline">Cancel</button>
                        <button id="confirmModalOk" class="btn btn-primary">OK</button>
                    </div>
                </div>
            </div>`;

            document.body.insertAdjacentHTML('beforeend', modalHtml);

            const modal = document.getElementById('confirmModal');
            const msg = document.getElementById('confirmModalMessage');
            const btnOk = document.getElementById('confirmModalOk');
            const btnCancel = document.getElementById('confirmModalCancel');

            let currentForm = null;

            function showModal(text, form) {
                currentForm = form || null;
                msg.textContent = text;
                modal.setAttribute('aria-hidden', 'false');
                modal.classList.add('open');
                // focus for accessibility
                btnCancel.focus();
            }

            function hideModal() {
                modal.setAttribute('aria-hidden', 'true');
                modal.classList.remove('open');
                currentForm = null;
            }

            // Wire cancel
            btnCancel.addEventListener('click', function(e){
                e.preventDefault(); hideModal();
            });

            // Wire ok
            btnOk.addEventListener('click', function(e){
                e.preventDefault();
                // mark form as confirmed so any submit handlers allow the submission
                if (currentForm) currentForm.__confirmed = true;
                hideModal();
                if (currentForm) currentForm.submit();
            });

            // Close on backdrop click or Escape
            modal.addEventListener('click', function(e){
                if (e.target.classList.contains('confirm-modal-backdrop')) hideModal();
            });
            document.addEventListener('keydown', function(e){ if (e.key === 'Escape') hideModal(); });

            // Attach to forms with data-confirm
            document.querySelectorAll('form[data-confirm]').forEach(f => {
                f.addEventListener('submit', function(e){
                    // If already confirmed via modal (form submission), allow
                    if (f.__confirmed) return true;
                    e.preventDefault();
                    const text = f.getAttribute('data-confirm') || 'Are you sure?';
                    showModal(text, f);
                });
            });
        })();
    </script>
        <style>
        /* Confirm modal styles - green on black theme */
        .confirm-modal { position: fixed; inset: 0; display: none; align-items: center; justify-content: center; z-index: 2000; }
        .confirm-modal.open { display: flex; }
        .confirm-modal-backdrop { position: absolute; inset: 0; background: rgba(0,0,0,0.7); backdrop-filter: blur(3px); }
        .confirm-modal-panel { position: relative; width: 420px; max-width: 90%; background: linear-gradient(180deg,#070707,#0b0b0b); border: 1px solid rgba(0,200,83,0.08); border-radius: 12px; box-shadow: 0 12px 48px rgba(0,0,0,0.7); padding: 22px; color: #fff; }
        .confirm-modal-body { padding: 8px 0 18px; font-size: 15px; color: #e6f7ee; }
        .confirm-modal-actions { display:flex; gap: 12px; justify-content: flex-end; }
        .confirm-modal .btn { min-width: 90px; border-radius: 8px; }
        .confirm-modal .btn-outline { background: transparent; border: 1px solid rgba(255,255,255,0.06); color: #dcdce0; }
        .confirm-modal .btn-primary { background: #00C853; color: #00120a; box-shadow: 0 8px 24px rgba(0,200,83,0.18); }
        .confirm-modal .btn-primary:hover { background: #00b74a; }
        .confirm-modal .btn-outline:hover { background: rgba(255,255,255,0.02); }
        </style>
</body>
</html>
