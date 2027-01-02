<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
        button.addEventListener('click', function () {
            const wrapper = button.closest('[data-password-wrapper]');
            const input = wrapper ? wrapper.querySelector('input') : null;
            if (!input) return;

            const showPassword = input.type === 'password';
            input.type = showPassword ? 'text' : 'password';

            const eyeOpen = button.querySelector('[data-eye-open]');
            const eyeClosed = button.querySelector('[data-eye-closed]');

            if (eyeOpen && eyeClosed) {
                eyeOpen.classList.toggle('hidden', showPassword);
                eyeClosed.classList.toggle('hidden', !showPassword);
            }

            button.setAttribute('aria-label', showPassword ? 'Sembunyikan password' : 'Tampilkan password');
            button.setAttribute('aria-pressed', showPassword ? 'true' : 'false');
        });
    });
});
</script>
