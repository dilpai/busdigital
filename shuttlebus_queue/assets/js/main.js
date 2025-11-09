/**
 * MAIN.JS - Script untuk halaman user (status.php)
 * Fungsi: Monitoring status antrian secara real-time
 */

let monitoringInterval = null;
let currentQueueNumber = null;
let lastStatus = null;

/**
 * Mulai monitoring status antrian
 */
function startMonitoring(queueNumber) {
    currentQueueNumber = queueNumber;
    
    // Cek status langsung
    checkStatus();
    
    // Cek status setiap 3 detik
    monitoringInterval = setInterval(checkStatus, 3000);
    
    // Load waiting list
    loadWaitingList();
    setInterval(loadWaitingList, 5000);
}

/**
 * Cek status antrian
 */
function checkStatus() {
    if (!currentQueueNumber) return;
    
    fetch(`get_status.php?number=${currentQueueNumber}`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data) {
                const status = data.data.status;
                
                // Jika status berubah menjadi 'called', tampilkan notifikasi
                if (status === 'called' && lastStatus !== 'called') {
                    showNotification(data.data.number);
                    playNotificationSound();
                    
                    // Update tampilan status
                    updateStatusDisplay(data.data);
                }
                
                lastStatus = status;
            }
        })
        .catch(error => {
            console.error('Error checking status:', error);
        });
}

/**
 * Update tampilan status
 */
function updateStatusDisplay(queueData) {
    const statusDisplay = document.getElementById('statusDisplay');
    if (!statusDisplay) return;
    
    // Update badge status
    const statusBadge = statusDisplay.querySelector('.badge');
    if (statusBadge) {
        statusBadge.className = `badge badge-${queueData.status}`;
        const statusText = {
            'waiting': 'Menunggu',
            'called': 'Dipanggil',
            'done': 'Selesai'
        };
        statusBadge.textContent = statusText[queueData.status];
    }
    
    // Tambahkan alert jika dipanggil
    if (queueData.status === 'called') {
        const existingAlert = statusDisplay.querySelector('.alert-success');
        if (!existingAlert) {
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-success pulse';
            alertDiv.innerHTML = `
                <i class="fas fa-bell"></i>
                <strong>ANTRIAN ANDA DIPANGGIL!</strong><br>
                Segera menuju shuttle bus.
            `;
            statusDisplay.appendChild(alertDiv);
        }
    }
}

/**
 * Tampilkan modal notifikasi
 */
function showNotification(queueNumber) {
    const modal = document.getElementById('notificationModal');
    const numberDisplay = document.getElementById('notificationNumber');
    
    if (modal && numberDisplay) {
        numberDisplay.textContent = String(queueNumber).padStart(3, '0');
        modal.classList.add('show');
        
        // Auto close setelah 10 detik
        setTimeout(() => {
            modal.classList.remove('show');
        }, 10000);
    }
}

/**
 * Tutup modal
 */
function closeModal() {
    const modal = document.getElementById('notificationModal');
    if (modal) {
        modal.classList.remove('show');
    }
}

/**
 * Play notification sound
 */
function playNotificationSound() {
    // Buat audio beep sederhana
    const audioContext = new (window.AudioContext || window.webkitAudioContext)();
    const oscillator = audioContext.createOscillator();
    const gainNode = audioContext.createGain();
    
    oscillator.connect(gainNode);
    gainNode.connect(audioContext.destination);
    
    oscillator.frequency.value = 800;
    oscillator.type = 'sine';
    
    gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
    gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.5);
    
    oscillator.start(audioContext.currentTime);
    oscillator.stop(audioContext.currentTime + 0.5);
    
    // Beep kedua
    setTimeout(() => {
        const osc2 = audioContext.createOscillator();
        const gain2 = audioContext.createGain();
        
        osc2.connect(gain2);
        gain2.connect(audioContext.destination);
        
        osc2.frequency.value = 1000;
        osc2.type = 'sine';
        
        gain2.gain.setValueAtTime(0.3, audioContext.currentTime);
        gain2.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.5);
        
        osc2.start(audioContext.currentTime);
        osc2.stop(audioContext.currentTime + 0.5);
    }, 200);
}

/**
 * Load daftar antrian menunggu
 */
function loadWaitingList() {
    const waitingList = document.getElementById('waitingList');
    if (!waitingList) return;
    
    fetch(`get_status.php?number=1`)
        .then(response => response.json())
        .then(data => {
            if (data.waiting_list && data.waiting_list.length > 0) {
                let html = '';
                data.waiting_list.forEach(queue => {
                    html += `
                        <div class="queue-item">
                            <div class="queue-item-number">${String(queue.number).padStart(3, '0')}</div>
                            <div class="queue-item-name">
                                ${escapeHtml(queue.name)}
                                ${queue.destination ? '<br><small style="color: #666;"><i class="fas fa-map-marker-alt"></i> ' + escapeHtml(queue.destination) + '</small>' : ''}
                                ${queue.departure_time ? '<br><small style="color: #666;"><i class="fas fa-clock"></i> ' + (queue.departure_time.length >= 5 ? escapeHtml(queue.departure_time.substring(0, 5)) : escapeHtml(queue.departure_time)) + ' WIB</small>' : ''}
                            </div>
                            <span class="badge badge-${queue.status}">Menunggu</span>
                        </div>
                    `;
                });
                waitingList.innerHTML = html;
            } else {
                waitingList.innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <p>Tidak ada antrian saat ini</p>
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error loading waiting list:', error);
            waitingList.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                    Gagal memuat daftar antrian
                </div>
            `;
        });
}

/**
 * Escape HTML untuk keamanan
 */
function escapeHtml(text) {
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.replace(/[&<>"']/g, m => map[m]);
}

/**
 * Stop monitoring saat halaman di-unload
 */
window.addEventListener('beforeunload', () => {
    if (monitoringInterval) {
        clearInterval(monitoringInterval);
    }
});

// Request notification permission
if ('Notification' in window && Notification.permission === 'default') {
    Notification.requestPermission();
}