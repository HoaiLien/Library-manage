// Nút Show / Hide mật khẩu ở trang đăng nhập
const toggleButton = document.getElementById('toggle-password');

if (toggleButton) {
    toggleButton.addEventListener('click', function() {
        const password = document.getElementById('password');
        const isHidden = password.type === 'password';

        password.type = isHidden ? 'text' : 'password';
        toggleButton.textContent = isHidden ? 'Hide' : 'Show';
    });
}