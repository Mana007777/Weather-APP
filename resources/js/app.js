import './bootstrap';

document.querySelector('.notification-bell').addEventListener('click', function() {
    const dropdown = this.querySelector('.notification-dropdown');
    dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
});