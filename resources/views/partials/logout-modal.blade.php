<div id="logout-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50">
  <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg w-11/12 max-w-md">
    <div class="p-6">
      <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Confirm Logout</h3>
      <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">Are you sure you want to log out? Your session will be ended.</p>
      <div class="mt-6 flex justify-end gap-3">
        <button type="button" class="px-4 py-2 border rounded" onclick="document.getElementById('logout-modal').classList.add('hidden')">Cancel</button>
        <button type="button" id="confirm-logout-btn" class="px-4 py-2 bg-red-600 text-white rounded">Log Out</button>
      </div>
    </div>
  </div>
</div>
<script>
// Close modal when clicking outside content
document.addEventListener('click', function(e) {
  const modal = document.getElementById('logout-modal');
  if (!modal) return;
  if (!modal.classList.contains('hidden')) {
    const dialog = modal.querySelector('div > div');
    if (dialog && !dialog.contains(e.target)) {
      modal.classList.add('hidden');
    }
  }
});

// Robust logout: submit via fetch to avoid form nesting issues
document.addEventListener('DOMContentLoaded', function() {
  const btn = document.getElementById('confirm-logout-btn');
  const modal = document.getElementById('logout-modal');
  if (!btn) return;
  btn.addEventListener('click', function() {
    // hide modal immediately
    if (modal) modal.classList.add('hidden');

    const tokenMeta = document.querySelector('meta[name="csrf-token"]');
    const token = tokenMeta ? tokenMeta.getAttribute('content') : null;
    const url = "{{ route('logout') }}";
    if (!token) {
      // fallback to submitting hidden form
      const f = document.getElementById('logout-form');
      if (f) f.submit();
      return;
    }

    fetch(url, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': token,
        'X-Requested-With': 'XMLHttpRequest'
      },
      body: JSON.stringify({})
    }).then(res => {
      // on success redirect to home
      if (res.ok) {
        window.location.href = '/';
      } else {
        // fallback to form submit
        const f = document.getElementById('logout-form');
        if (f) f.submit();
      }
    }).catch(() => {
      const f = document.getElementById('logout-form');
      if (f) f.submit();
    });
  });
});
</script>