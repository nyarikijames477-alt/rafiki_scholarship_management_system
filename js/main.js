// ============================================================
// Rafiki Scholarship — small client-side helpers
// ============================================================

document.addEventListener('DOMContentLoaded', function () {

    // Mobile nav toggle
    var toggle = document.getElementById('navToggle');
    var links = document.getElementById('navLinks');
    if (toggle && links) {
        toggle.addEventListener('click', function () {
            links.classList.toggle('open');
        });
    }

    // Password show/hide eye toggles
    document.querySelectorAll('.eye-toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(this.dataset.target);
            if (!input) return;
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            var eye = this.querySelector('.icon-eye');
            var eyeOff = this.querySelector('.icon-eye-off');
            if (eye) eye.style.display = show ? 'none' : '';
            if (eyeOff) eyeOff.style.display = show ? '' : 'none';
        });
    });

    // Confirm password must match (register form)
    var form = document.querySelector('form[data-validate-password]');
    if (form) {
        form.addEventListener('submit', function (event) {
            var password = form.querySelector('[name="password"]');
            var confirm = form.querySelector('[name="confirm_password"]');
            if (password && confirm && password.value !== confirm.value) {
                event.preventDefault();
                alert('Passwords do not match. Please check and try again.');
                confirm.focus();
            }
        });
    }
});
