// Validação no frontend
document.getElementById('resetPasswordForm').addEventListener('submit', function(e) {
    const password = document.getElementById('password').value;
    const confirmation = document.getElementById('password_confirmation').value;

    if (password !== confirmation) {
        e.preventDefault();
        alert('As senhas não coincidem!');
        return;
    }

    if (password.length < 8) {
        e.preventDefault();
        alert('A senha deve ter no mínimo 8 caracteres!');
        return;
    }

    if (!/[a-z]/i.test(password)) {
        e.preventDefault();
        alert('A senha deve conter pelo menos uma letra!');
        return;
    }

    if (!/[0-9]/.test(password)) {
        e.preventDefault();
        alert('A senha deve conter pelo menos um número!');
        return;
    }
});