document.addEventListener('DOMContentLoaded', () => {
  // Delete confirmation modal
  const modalEl = document.getElementById('confirmDeleteModal');
  const msgEl = document.getElementById('confirmDeleteMessage');
  const confirmBtn = document.getElementById('confirmDeleteBtn');
  let pendingForm = null;

  if (modalEl && msgEl && confirmBtn && typeof bootstrap !== 'undefined') {
    const bsModal = new bootstrap.Modal(modalEl);

    document.addEventListener('click', (event) => {
      const trigger = event.target.closest('[data-confirm-delete]');
      if (!trigger) return;

      const form = trigger.closest('form');
      if (!form) return;

      event.preventDefault();
      pendingForm = form;
      msgEl.textContent =
        trigger.getAttribute('data-confirm-message') ||
        'Yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.';
      bsModal.show();
    });

    confirmBtn.addEventListener('click', () => {
      if (pendingForm) pendingForm.submit();
      bsModal.hide();
    });

    modalEl.addEventListener('hidden.bs.modal', () => {
      pendingForm = null;
    });
  }

  // Cover upload preview
  const coverInput = document.querySelector('[data-cover-input]');
  const coverPreview = document.querySelector('[data-cover-preview]');
  if (coverInput && coverPreview) {
    coverInput.addEventListener('change', () => {
      const file = coverInput.files?.[0];
      if (!file || !['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
        return;
      }
      const reader = new FileReader();
      reader.onload = (e) => {
        if (typeof e.target?.result === 'string') {
          coverPreview.src = e.target.result;
        }
      };
      reader.readAsDataURL(file);
    });
  }

  // Star rating picker label
  const ratingLabels = {
    1: '1/5 — Sangat Kurang',
    2: '2/5 — Kurang',
    3: '3/5 — Cukup',
    4: '4/5 — Bagus',
    5: '5/5 — Luar Biasa',
  };

  document.querySelectorAll('.gl-star-picker').forEach((picker) => {
    const labelTarget = picker.closest('form')?.querySelector('[data-rating-label]');
    if (!labelTarget) return;

    const updateLabel = (value) => {
      labelTarget.textContent = ratingLabels[value] || 'Pilih bintang 1 sampai 5';
    };

    const checked = picker.querySelector('input:checked');
    if (checked) updateLabel(Number(checked.value));

    picker.querySelectorAll('input').forEach((input) => {
      input.addEventListener('change', () => updateLabel(Number(input.value)));
    });
    picker.querySelectorAll('label').forEach((lbl) => {
      lbl.addEventListener('mouseenter', () => {
        const forId = lbl.getAttribute('for');
        const targetInput = forId ? document.getElementById(forId) : null;
        if (targetInput) updateLabel(Number(targetInput.value));
      });
    });
    picker.addEventListener('mouseleave', () => {
      const current = picker.querySelector('input:checked');
      updateLabel(current ? Number(current.value) : 0);
    });
  });

  // Review character counter
  document.querySelectorAll('[data-char-count]').forEach((textarea) => {
    const targetId = textarea.getAttribute('data-char-count');
    const counter = targetId ? document.getElementById(targetId) : null;
    if (!counter) return;

    const update = () => {
      const len = textarea.value.trim().length;
      counter.textContent = `${len} / 2000 karakter`;
      counter.classList.toggle('text-danger', len > 0 && (len < 10 || len > 2000));
    };
    textarea.addEventListener('input', update);
    update();
  });

  // Mobile admin sidebar toggle
  const sidebar = document.getElementById('adminSidebar');
  const backdrop = document.getElementById('adminBackdrop');
  const toggleBtn = document.getElementById('adminSidebarToggle');

  if (sidebar && backdrop && toggleBtn) {
    const closeSidebar = () => {
      sidebar.classList.remove('open');
      backdrop.classList.remove('open');
    };
    toggleBtn.addEventListener('click', () => {
      sidebar.classList.toggle('open');
      backdrop.classList.toggle('open');
    });
    backdrop.addEventListener('click', closeSidebar);
  }
});
