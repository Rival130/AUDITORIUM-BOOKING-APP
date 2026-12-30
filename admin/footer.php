    </main>
  </div>

  <footer class="bg-primary text-white-50 text-center py-3 mt-auto small">
    <div class="container">
      <p class="mb-0">&copy; 2024 - Department of <a href="https://layanancoding.com" class="text-white fw-semibold text-decoration-underline">Informatics Engineering</a></p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    (function () {
      var toggle = document.getElementById('adminMenuToggle');
      var sidebar = document.getElementById('adminSidebar');
      if (!toggle || !sidebar) return;

      var backdrop = document.createElement('div');
      backdrop.className = 'admin-mobile-backdrop';
      backdrop.setAttribute('aria-hidden', 'true');
      document.body.appendChild(backdrop);

      function closeMenu() {
        sidebar.classList.remove('is-open');
        backdrop.classList.remove('is-visible');
        toggle.setAttribute('aria-expanded', 'false');
      }

      toggle.addEventListener('click', function () {
        if (window.matchMedia('(min-width: 992px)').matches) return;
        var isOpen = sidebar.classList.toggle('is-open');
        backdrop.classList.toggle('is-visible', isOpen);
        toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      });

      backdrop.addEventListener('click', closeMenu);
      var closeButton = sidebar.querySelector('.btn-close');
      if (closeButton) closeButton.addEventListener('click', closeMenu);
      sidebar.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', closeMenu);
      });

      window.addEventListener('resize', function () {
        if (window.matchMedia('(min-width: 992px)').matches) closeMenu();
      });
    }());
  </script>
  <script src="ckeditor/ckeditor.js"></script>
  <script type="text/javascript">
    if (document.getElementById('alamat')) {
      CKEDITOR.replace('alamat', { height: 260 });
    }
  </script>
</body>
</html>
