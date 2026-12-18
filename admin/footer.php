    </main>
  </div>

  <footer class="footer show-false">
    <p>&copy; 2024 - Department of <a href="https://layanancoding.com">Informatics Engineering</a></p>
  </footer>

  <script>
    (function() {
      var toggle = document.getElementById('adminSidebarToggle');
      var sidebar = document.getElementById('adminSidebar');
      var backdrop = document.getElementById('sidebarBackdrop');

      function setOpen(open) {
        if (!sidebar || !backdrop || !toggle) return;
        sidebar.classList.toggle('active', open);
        backdrop.classList.toggle('active', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      }

      if (toggle && sidebar && backdrop) {
        toggle.addEventListener('click', function() {
          setOpen(!sidebar.classList.contains('active'));
        });
        backdrop.addEventListener('click', function() {
          setOpen(false);
        });
        document.addEventListener('keydown', function(e) {
          if (e.key === 'Escape' && sidebar.classList.contains('active')) {
            setOpen(false);
          }
        });
      }
    })();
  </script>

  <script src="ckeditor/ckeditor.js"></script>
  <script type="text/javascript">
    if (document.getElementById('alamat')) {
      CKEDITOR.replace('alamat', { height: 260 });
    }
  </script>
</body>
</html>
