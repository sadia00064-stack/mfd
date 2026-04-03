<!-- Footer -->
            <footer class="footer footer-transparent d-print-none">
                <div class="container-xl">
                    <div class="row text-center align-items-center">
                        <div class="col-12 col-lg-auto">
                            <ul class="list-inline list-inline-dots mb-0">
                                <li class="list-inline-item">
                                    Copyright &copy; <?php echo date('Y'); ?>
                                    <a href="#" class="link-secondary">myFLIGHTDATA</a>.
                                    All rights reserved.
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <script>
        // Sidebar overlay: sync body class with collapse state on mobile/tablet
        (function () {
            var sidebarMenu = document.getElementById('sidebar-menu');
            var backdrop = document.getElementById('sidebarBackdrop');
            if (sidebarMenu) {
                var updateBodyClass = function () {
                    document.body.classList.toggle('sidebar-overlay-show', sidebarMenu.classList.contains('show'));
                };
                sidebarMenu.addEventListener('show.bs.collapse', updateBodyClass);
                sidebarMenu.addEventListener('shown.bs.collapse', updateBodyClass);
                sidebarMenu.addEventListener('hide.bs.collapse', updateBodyClass);
                sidebarMenu.addEventListener('hidden.bs.collapse', updateBodyClass);
            }
            if (backdrop && sidebarMenu) {
                backdrop.addEventListener('click', function () {
                    var collapse = typeof bootstrap !== 'undefined' && bootstrap.Collapse ? bootstrap.Collapse.getInstance(sidebarMenu) : null;
                    if (collapse) collapse.hide();
                });
            }
        })();
        // Theme switcher
        (function () {
            const storageKey = 'myflightdata-theme';
            const themeAnchors = document.querySelectorAll('[data-theme]');
            const applyTheme = (theme) => {
                if (!theme) return;
                document.documentElement.setAttribute('data-bs-theme', theme);
                localStorage.setItem(storageKey, theme);
            };

            themeAnchors.forEach((anchor) => {
                anchor.addEventListener('click', (event) => {
                    event.preventDefault();
                    const theme = anchor.dataset.theme;
                    applyTheme(theme);
                });
            });
        })();
        // Sidebar dropdowns: close when clicking outside
        (function () {
            document.addEventListener('click', function (e) {
                var sidebar = document.querySelector('.navbar-vertical');
                if (!sidebar || sidebar.contains(e.target)) return;
                sidebar.querySelectorAll('.nav-item.dropdown.show').forEach(function (item) {
                    item.classList.remove('show');
                    var toggle = item.querySelector('[data-bs-toggle="dropdown"]');
                    var menu = item.querySelector('.dropdown-menu');
                    if (toggle) toggle.setAttribute('aria-expanded', 'false');
                    if (menu) menu.classList.remove('show');
                });
            });
        })();
            </script>
</body>
</html>