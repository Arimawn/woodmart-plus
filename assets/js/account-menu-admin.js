const accountMenuForm = document.getElementById('pst-admin-navigation-form');

if (accountMenuForm) {
    const list = accountMenuForm.querySelector('[data-pst-menu-rows]');
    const status = accountMenuForm.querySelector('[data-pst-menu-status]');

    function updateMoveButtons() {
        for (const row of list.children) {
            row.querySelector('.pst-admin-menu__moves').hidden = false;
            row.querySelector('[data-pst-move="up"]').disabled = !row.previousElementSibling;
            row.querySelector('[data-pst-move="down"]').disabled = !row.nextElementSibling;
        }
    }

    updateMoveButtons();
    list.addEventListener('click', (event) => {
        const button = event.target.closest('[data-pst-move]');
        if (!button || button.disabled) {
            return;
        }

        const row = button.closest('.pst-admin-menu__row');
        const up = button.dataset.pstMove === 'up';
        const neighbour = up ? row.previousElementSibling : row.nextElementSibling;
        list.insertBefore(up ? row : neighbour, up ? neighbour : row);
        updateMoveButtons();

        const nextControl = button.disabled ? row.querySelector('[data-pst-move]:enabled') : button;
        nextControl.focus();
        const position = Array.from(list.children).indexOf(row) + 1;
        status.textContent = row.querySelector('strong').textContent + ' (' + position + '/' + list.children.length + ')';
    });
}
