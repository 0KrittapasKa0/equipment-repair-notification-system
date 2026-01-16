if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initStatusColorSelect);
} else {
    initStatusColorSelect();
}

function initStatusColorSelect() {
    const statusSelect = document.getElementById('status');
    if (!statusSelect) return;
    
    statusSelect.addEventListener('change', function () {
        this.classList.remove('text-warning', 'text-success', 'text-danger');
        
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption.classList.contains('text-warning')) {
            this.classList.add('text-warning');
        } else if (selectedOption.classList.contains('text-success')) {
            this.classList.add('text-success');
        } else if (selectedOption.classList.contains('text-danger')) {
            this.classList.add('text-danger');
        }
    });
}