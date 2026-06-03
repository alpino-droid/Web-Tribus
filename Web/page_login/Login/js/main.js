//lihat password login
document.querySelector('input[type="checkbox"]').addEventListener('change', function() {
    const passwordInput = document.querySelector('input[name="var2"]');
    passwordInput.type = this.checked ? 'text' : 'password';
});

