/**
 * ADMIN.JS - Script untuk halaman admin
 * Fungsi: Kelola antrian, panggil nomor, refresh data
 */

let refreshInterval = null;

/**
 * Inisialisasi saat halaman dimuat
 */
document.addEventListener('DOMContentLoaded', function() {
    // Load data awal
    refreshQueue();
    
    // Auto refresh setiap 5 detik
    refreshInterval = setInterval(refreshQueue, 5000);
});

/**
 * Refresh daftar antrian
 */
function refreshQueue() {
    const queueTable = document.getElementById('queueTable');
    if (!queueTable) return;
    
    fetch('get_queue.php')
        .then(response => response.text())
        .then(html => {
            queueTable.innerHTML = html;
            updateStats();
        })
        .catch(error => {
            console.error('Error refreshing queue:', error);
            queueTable.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                    Gagal memuat data antrian
                </div>
            `;
        });
}

/**
 * Panggil antrian
 */
function callQueue(id, number) {
    if (!confirm(`Panggil antrian nomor ${String(number).padStart(3, '0')}?`)) {
        return;
    }
    
    const formData = new FormData();
    formData.append('id', id);
    
    fetch('call.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('Antrian berhasil dipanggil!', 'success');
            refreshQueue();
        } else {
            showAlert(data.message || 'Gagal memanggil antrian', 'danger');
        }
    })
    .catch(error => {
        console.error('Error calling queue:', error);
        showAlert('Terjadi kesalahan. Silakan coba lagi.', 'danger');
    });
}

/**
 * Tandai antrian selesai
 */
function markDone(id) {
    if (!confirm('Tandai antrian ini sebagai selesai?')) {
        return;
    }
    
    // Implementasi update status ke 'done' (mirip dengan call.php)
    // Untuk saat ini, hanya refresh
    showAlert('Fitur ini akan segera tersedia', 'info');
}

/**
 * Reset semua antrian
 */
function resetQueue() {
    const confirmation = prompt('Ketik "RESET" untuk menghapus semua antrian:');
    
    if (confirmation !== 'RESET') {
        showAlert('Reset dibatalkan', 'info');
        return;
    }
    
    const formData = new FormData();
    formData.append('confirm', 'RESET');
    
    fetch('reset.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('Semua antrian berhasil direset!', 'success');
            refreshQueue();
        } else {
            showAlert(data.message || 'Gagal mereset antrian', 'danger');
        }
    })
    .catch(error => {
        console.error('Error resetting queue:', error);
        showAlert('Terjadi kesalahan. Silakan coba lagi.', 'danger');
    });
}

/**
 * Update statistik
 */
function updateStats() {
    // Hitung dari tabel yang sudah di-load
    const table = document.querySelector('.data-table');
    if (!table) return;
    
    const rows = table.querySelectorAll('tbody tr');
    let waiting = 0;
    let called = 0;
    let total = rows.length;
    
    rows.forEach(row => {
        const status = row.getAttribute('data-status');
        if (status === 'waiting') waiting++;
        if (status === 'called') called++;
    });
    
    // Update tampilan
    const statWaiting = document.getElementById('statWaiting');
    const statCalled = document.getElementById('statCalled');
    const statTotal = document.getElementById('statTotal');
    
    if (statWaiting) statWaiting.textContent = waiting;
    if (statCalled) statCalled.textContent = called;
    if (statTotal) statTotal.textContent = total;
}

/**
 * Tampilkan alert notification
 */
function showAlert(message, type = 'info') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.style.position = 'fixed';
    alertDiv.style.top = '20px';
    alertDiv.style.right = '20px';
    alertDiv.style.zIndex = '9999';
    alertDiv.style.minWidth = '300px';
    alertDiv.style.animation = 'slideUp 0.3s ease';
    
    const icon = {
        'success': 'fa-check-circle',
        'danger': 'fa-exclamation-circle',
        'warning': 'fa-exclamation-triangle',
        'info': 'fa-info-circle'
    };
    
    alertDiv.innerHTML = `
        <i class="fas ${icon[type] || icon['info']}"></i>
        ${message}
    `;
    
    document.body.appendChild(alertDiv);
    
    // Auto remove setelah 5 detik
    setTimeout(() => {
        alertDiv.style.opacity = '0';
        setTimeout(() => alertDiv.remove(), 300);
    }, 5000);
}

/**
 * Stop interval saat halaman di-unload
 */
window.addEventListener('beforeunload', () => {
    if (refreshInterval) {
        clearInterval(refreshInterval);
    }
});

/**
 * Export data (future feature)
 */
function exportData() {
    showAlert('Fitur export akan segera tersedia', 'info');
}

/**
 * Print data (future feature)
 */
function printData() {
    window.print();
}