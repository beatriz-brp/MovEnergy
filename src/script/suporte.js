// Support Form Handler
document.addEventListener('DOMContentLoaded', () => {
    const supportForm = document.getElementById('supportForm');
    const successMessage = document.getElementById('successMessage');
    const fileInput = document.getElementById('attachment');
    const fileName = document.querySelector('.file-name');

    // File input handler
    if (fileInput) {
        fileInput.addEventListener('change', (e) => {
            if (e.target.files.length > 0) {
                fileName.textContent = e.target.files[0].name;
            } else {
                fileName.textContent = 'Nenhum arquivo selecionado';
            }
        });
    }

    // Form submission
    if (supportForm) {
        supportForm.addEventListener('submit', (e) => {
            e.preventDefault();

            // Gera número de chamado aleatório
            const ticketNumber = Math.floor(100000 + Math.random() * 900000);
            document.getElementById('ticketNumber').textContent = ticketNumber;

            // Esconde formulário e mostra mensagem de sucesso
            supportForm.style.display = 'none';
            successMessage.classList.add('show');

            // Simula envio de email (em produção, enviar para backend)
            console.log('Formulário enviado:', {
                name: document.getElementById('name').value,
                email: document.getElementById('email').value,
                phone: document.getElementById('phone').value,
                category: document.getElementById('category').value,
                subject: document.getElementById('subject').value,
                message: document.getElementById('message').value,
                ticketNumber: ticketNumber
            });

            // Reset após 5 segundos
            setTimeout(() => {
                supportForm.reset();
                supportForm.style.display = 'block';
                successMessage.classList.remove('show');
                fileName.textContent = 'Nenhum arquivo selecionado';
            }, 5000);
        });
    }

    // Phone mask
    const phoneInput = document.getElementById('phone');
    if (phoneInput) {
        phoneInput.addEventListener('input', (e) => {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 11) value = value.substring(0, 11);
            
            if (value.length > 6) {
                value = value.replace(/^(\d{2})(\d{5})(\d{0,4}).*/, '($1) $2-$3');
            } else if (value.length > 2) {
                value = value.replace(/^(\d{2})(\d{0,5})/, '($1) $2');
            } else if (value.length > 0) {
                value = value.replace(/^(\d*)/, '($1');
            }
            
            e.target.value = value;
        });
    }
});