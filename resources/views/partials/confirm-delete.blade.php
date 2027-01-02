<dialog id="ims-confirm" aria-labelledby="ims-confirm-title"
        class="m-auto w-[calc(100%-2rem)] max-w-sm rounded-2xl p-6 shadow-2xl backdrop:bg-slate-950/50">
    <h2 id="ims-confirm-title" class="text-lg font-bold text-slate-900">Confirm deletion</h2>
    <p id="ims-confirm-text" class="mt-2 text-sm text-slate-600"></p>
    <form method="dialog" class="mt-6 flex justify-end gap-3">
        <button value="cancel" class="ims-btn ims-btn-secondary" autofocus>Cancel</button>
        <button value="delete" class="ims-btn bg-red-600 text-white hover:bg-red-700">Delete</button>
    </form>
</dialog>

@push('scripts')
<script>
    (() => {
        const dialog = document.getElementById('ims-confirm');
        if (!dialog.showModal) return; // the native confirm() stays as fallback

        let pending = null;

        document.querySelectorAll('form[data-confirm]').forEach((form) => {
            form.onsubmit = null;
            form.addEventListener('submit', (event) => {
                event.preventDefault();
                pending = form;
                document.getElementById('ims-confirm-text').textContent = form.dataset.confirm;
                dialog.returnValue = '';
                dialog.showModal();
            });
        });

        dialog.addEventListener('close', () => {
            if (dialog.returnValue === 'delete' && pending) pending.submit();
            pending = null;
        });
    })();
</script>
@endpush