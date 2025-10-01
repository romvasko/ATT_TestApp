// Простой фильтр для таблицы
function initFilter() {
    const filterInput = document.getElementById('userFilter');
    const table = document.getElementById('ordersTable');
    
    if (!filterInput || !table) return;
    
    filterInput.addEventListener('input', function(e) {
        const searchText = e.target.value.toLowerCase();
        const rows = table.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            const userName = row.getAttribute('data-user-name') || '';
            if (userName.includes(searchText)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
}

// Запускаем когда страница загрузится
document.addEventListener('DOMContentLoaded', initFilter);