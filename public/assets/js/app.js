document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('sidebar');
    document.querySelectorAll('[data-open-menu]').forEach(btn => {
        btn.addEventListener('click', () => sidebar?.classList.add('open'));
    });
    document.querySelectorAll('[data-close-menu]').forEach(btn => {
        btn.addEventListener('click', () => sidebar?.classList.remove('open'));
    });

    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', (event) => {
            const message = el.getAttribute('data-confirm') || 'Confirmar ação?';
            if (!confirm(message)) {
                event.preventDefault();
            }
        });
    });

    document.querySelectorAll('[data-money]').forEach(input => {
        input.addEventListener('blur', () => {
            const raw = input.value.replace(/[^0-9,.-]/g, '').replace('.', '').replace(',', '.');
            const value = parseFloat(raw || '0');
            input.value = value.toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        });
    });

    window.Salonaria = {
        money(value) {
            return Number(value || 0).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
        },
        number(value) {
            return Number(value || 0).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }
    };
});
