    </main>
  </div>

  <div class="modal fade" id="adminConfirmationModal" tabindex="-1" aria-labelledby="adminConfirmationTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content admin-confirmation-content">
        <div class="modal-header">
          <h2 class="modal-title fs-5 fw-bold" id="adminConfirmationTitle">Confirm action</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cancel"></button>
        </div>
        <div class="modal-body" id="adminConfirmationMessage">Are you sure you want to continue?</div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-primary" id="adminConfirmationSubmit">Confirm</button>
        </div>
      </div>
    </div>
  </div>

  <footer class="bg-primary text-white-50 text-center py-3 mt-auto small">
    <div class="container">
      <p class="mb-0">&copy; 2024 - Department of <a href="https://layanancoding.com" class="text-white fw-semibold text-decoration-underline">Informatics Engineering</a></p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    (function () {
      var modalElement = document.getElementById('adminConfirmationModal');
      var confirmButton = document.getElementById('adminConfirmationSubmit');
      var pendingForm = null;
      var pendingSubmitter = null;

      if (modalElement && window.bootstrap) {
        var modal = new bootstrap.Modal(modalElement);
        var pendingResolver = null;
        window.adminConfirm = function (title, message, buttonLabel) {
          return new Promise(function (resolve) {
            pendingResolver = resolve;
            document.getElementById('adminConfirmationTitle').textContent = title || 'Confirm action';
            document.getElementById('adminConfirmationMessage').textContent = message || 'Are you sure you want to continue?';
            confirmButton.textContent = buttonLabel || 'Confirm';
            modal.show();
          });
        };

        document.addEventListener('submit', function (event) {
          var form = event.target;
          var submitter = event.submitter;
          var control = submitter && submitter.hasAttribute('data-confirm')
            ? submitter
            : (form.hasAttribute('data-confirm') ? form : form.querySelector('[data-confirm]'));
          if (!control || form.dataset.confirmed === 'true') return;

          event.preventDefault();
          pendingForm = form;
          pendingSubmitter = submitter || control;
          document.getElementById('adminConfirmationTitle').textContent = control.dataset.confirmTitle || 'Confirm action';
          document.getElementById('adminConfirmationMessage').textContent = control.dataset.confirmMessage || 'Are you sure you want to continue?';
          confirmButton.textContent = control.dataset.confirmButton || 'Confirm';
          modal.show();
        });

        confirmButton.addEventListener('click', function () {
          if (pendingResolver) {
            var resolveAction = pendingResolver;
            pendingResolver = null;
            resolveAction(true);
            modal.hide();
            return;
          }
          if (!pendingForm) return;
          var form = pendingForm;
          var submitter = pendingSubmitter;
          pendingForm = null;
          pendingSubmitter = null;
          form.dataset.confirmed = 'true';
          confirmButton.disabled = true;
          if (form.requestSubmit) {
            if (submitter && submitter.form === form) form.requestSubmit(submitter);
            else form.requestSubmit();
          } else {
            form.submit();
          }
          window.setTimeout(function () { confirmButton.disabled = false; }, 1000);
          modal.hide();
        });

        modalElement.addEventListener('hidden.bs.modal', function () {
          if (pendingResolver) {
            var resolveAction = pendingResolver;
            pendingResolver = null;
            resolveAction(false);
          }
          pendingForm = null;
          pendingSubmitter = null;
        });
      }
    }());
  </script>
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
      CKEDITOR.replace('alamat', {
        height: 260,
        toolbar: [
          { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'RemoveFormat'] },
          { name: 'paragraph', items: ['NumberedList', 'BulletedList', 'Blockquote'] },
          { name: 'links', items: ['Link', 'Unlink'] },
          { name: 'styles', items: ['Format'] }
        ]
      });
    }
  </script>
</body>
</html>
