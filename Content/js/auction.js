/**
 * Xử lý đồng hồ đếm ngược, Đặt giá Realtime và Đồng bộ phòng đấu giá (Anti-Sniping & Top 3)
 */

let lastKnownAuctionPrice = null;
let lastKnownBidCount = null;
let lastKnownStatus = null;

document.addEventListener('DOMContentLoaded', function () {
    // 1. Khởi động tất cả đồng hồ đếm ngược trên trang
    initAuctionTimers();

    // 2. Xử lý form đặt giá AJAX trên trang chi tiết đấu giá
    initBiddingForm();

    // 3. Khởi chạy đồng bộ phòng đấu giá trực tiếp (Live Polling 2.5s không cần tải lại trang)
    initLiveAuctionRoomPolling();
});

// Hàm khởi tạo bộ đếm ngược
function initAuctionTimers() {
    const timerElements = document.querySelectorAll('.auction-timer');
    if (timerElements.length === 0) return;

    function updateTimers() {
        timerElements.forEach(el => {
            let seconds = parseInt(el.getAttribute('data-seconds'), 10);
            if (isNaN(seconds)) return;

            if (seconds <= 0) {
                el.innerHTML = '<span class="text-danger fw-bold"><i class="fas fa-lock"></i> Đã kết thúc</span>';
                return;
            }

            seconds--;
            el.setAttribute('data-seconds', seconds);

            const days = Math.floor(seconds / (3600 * 24));
            const hours = Math.floor((seconds % (3600 * 24)) / 3600);
            const minutes = Math.floor((seconds % 3600) / 60);
            const secs = Math.floor(seconds % 60);

            let html = '';
            if (days > 0) {
                html += `<span class="timer-unit">${days}d</span>:`;
            }
            html += `<span class="timer-unit">${String(hours).padStart(2, '0')}h</span>:`;
            html += `<span class="timer-unit">${String(minutes).padStart(2, '0')}m</span>:`;
            html += `<span class="timer-unit">${String(secs).padStart(2, '0')}s</span>`;

            el.innerHTML = html;
        });
    }

    updateTimers();
    setInterval(updateTimers, 1000);
}

// Xử lý gửi bid qua AJAX (Cập nhật trực tiếp không cần reload trang)
function initBiddingForm() {
    const bidForm = document.getElementById('form-dat-gia');
    if (!bidForm) return;

    bidForm.addEventListener('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(bidForm);
        const submitBtn = bidForm.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang gửi giá...';

        fetch('index.php?action=daugiachitiet&act=dat_gia', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;

            if (data.status) {
                syncAuctionRoomRealtime(true);
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: data.extended ? 'Đặt giá thành công (+2 phút bù giờ!)' : 'Đặt giá thành công!',
                        text: data.message,
                        timer: 2600,
                        showConfirmButton: true,
                        confirmButtonColor: '#542b14'
                    });
                } else {
                    alert(data.message);
                }
            } else {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Thông báo từ Sàn Đấu Giá',
                        text: data.message,
                        confirmButtonColor: '#542b14'
                    });
                } else {
                    alert(data.message);
                }
            }
        })
        .catch(err => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
            console.error(err);
            alert('Có lỗi kết nối máy chủ, vui lòng thử lại!');
        });
    });
}

// Đồng bộ trạng thái phòng đấu giá trực tiếp mỗi 2.5 giây
function initLiveAuctionRoomPolling() {
    const bidForm = document.getElementById('form-dat-gia');
    const guestBox = document.getElementById('guest-auction-box');
    const auctionId = (bidForm && bidForm.dataset.auctionId) || (guestBox && guestBox.dataset.auctionId);
    if (!auctionId) return;

    syncAuctionRoomRealtime(false);
    setInterval(() => syncAuctionRoomRealtime(false), 2500);
}

function syncAuctionRoomRealtime(forceFlash = false) {
    const bidForm = document.getElementById('form-dat-gia');
    const guestBox = document.getElementById('guest-auction-box');
    const auctionId = (bidForm && bidForm.dataset.auctionId) || (guestBox && guestBox.dataset.auctionId);
    if (!auctionId) return;

    fetch('index.php?action=daugiachitiet&act=api_live_state&id=' + auctionId)
        .then(r => r.json())
        .then(data => {
            if (!data || !data.status || !data.phien) return;
            const p = data.phien;
            const bids = data.bids || [];

            // Nếu phiên vừa chuyển sang kết thúc (2) hoặc hết giờ (3), tải lại trang 1 lần để hiển thị Banner Thanh Toán Top 3
            if (lastKnownStatus !== null && lastKnownStatus === 1 && p.trang_thai !== 1) {
                window.location.reload();
                return;
            }
            lastKnownStatus = p.trang_thai;

            // Cập nhật giá hiện tại & hiệu ứng nháy sáng khi có người đặt giá mới
            const priceEl = document.getElementById('live-current-price');
            const countEl = document.getElementById('live-bid-count');
            const priceCard = document.getElementById('live-price-card');

            if (priceEl && p.gia_hien_tai_fmt) {
                priceEl.textContent = p.gia_hien_tai_fmt;
            }
            if (countEl) {
                countEl.innerHTML = `<i class="fas fa-users me-1"></i> ${p.so_luot_dau} lượt tham gia`;
            }

            if ((lastKnownAuctionPrice !== null && lastKnownAuctionPrice !== p.gia_hien_tai) || forceFlash) {
                if (priceCard) {
                    priceCard.style.transition = 'transform 0.3s ease, box-shadow 0.3s ease';
                    priceCard.style.transform = 'scale(1.02)';
                    priceCard.style.boxShadow = '0 0 25px rgba(255, 215, 0, 0.5)';
                    setTimeout(() => {
                        priceCard.style.transform = 'scale(1)';
                        priceCard.style.boxShadow = 'none';
                    }, 900);
                }

                // Cập nhật các nút chọn nhanh mức giá & ô input nếu giá sàn vừa tăng
                const btn1 = document.getElementById('btn-quick-1');
                const btn2 = document.getElementById('btn-quick-2');
                const btn3 = document.getElementById('btn-quick-3');
                const minText = document.getElementById('min-next-bid-text');
                const inputGia = document.getElementById('input-gia-dat');

                if (btn1) {
                    btn1.setAttribute('onclick', `setQuickBid(${p.gia_goi_y_1})`);
                    btn1.innerHTML = `+1 Bước: ${Number(p.gia_goi_y_1).toLocaleString('vi-VN')} đ`;
                }
                if (btn2) {
                    btn2.setAttribute('onclick', `setQuickBid(${p.gia_goi_y_2})`);
                    btn2.innerHTML = `+2 Bước: ${Number(p.gia_goi_y_2).toLocaleString('vi-VN')} đ`;
                }
                if (btn3) {
                    btn3.setAttribute('onclick', `setQuickBid(${p.gia_goi_y_3})`);
                    btn3.innerHTML = `+3 Bước: ${Number(p.gia_goi_y_3).toLocaleString('vi-VN')} đ`;
                }
                if (minText) {
                    minText.textContent = Number(p.gia_goi_y_1).toLocaleString('vi-VN') + ' VNĐ';
                }
                if (inputGia) {
                    inputGia.min = p.gia_goi_y_1;
                    if (parseFloat(inputGia.value || 0) < p.gia_goi_y_1) {
                        inputGia.value = p.gia_goi_y_1;
                    }
                }
            }
            lastKnownAuctionPrice = p.gia_hien_tai;
            lastKnownBidCount = p.so_luot_dau;

            // Đồng bộ lại thời gian đếm ngược (Hỗ trợ Anti-Sniping cộng thêm 2 phút)
            const timerEl = document.getElementById('live-auction-timer');
            if (timerEl && p.trang_thai === 1) {
                const currentTimerSec = parseInt(timerEl.getAttribute('data-seconds'), 10);
                if (Math.abs(currentTimerSec - p.giay_con_lai) > 3) {
                    timerEl.setAttribute('data-seconds', p.giay_con_lai);
                }
            }

            // Hiển thị thông báo người đang dẫn đầu
            const leaderAlert = document.getElementById('live-leader-alert');
            const currentUserId = bidForm ? parseInt(bidForm.dataset.currentUser || '0', 10) : 0;
            if (leaderAlert && currentUserId > 0) {
                if (p.id_leader === currentUserId) {
                    leaderAlert.classList.remove('d-none');
                } else {
                    leaderAlert.classList.add('d-none');
                }
            }

            // Cập nhật bảng lịch sử trả giá
            const tbody = document.getElementById('live-bid-tbody');
            if (tbody && bids.length > 0) {
                let html = '';
                bids.forEach(b => {
                    const crown = b.rank === 1 ? '<i class="fas fa-crown text-warning me-1" title="Đang dẫn đầu"></i>' : '';
                    const meBadge = b.is_me ? '<span class="badge bg-warning text-dark ms-1">Bạn</span>' : '';
                    const priceClass = b.rank === 1 ? 'text-warning' : 'text-light';
                    html += `
                        <tr>
                            <td>${crown}${b.masked_name.replace(' (Bạn)', '')}${meBadge}</td>
                            <td class="fw-bold ${priceClass}">${b.gia_dat_fmt}</td>
                            <td class="text-secondary small">${b.thoi_gian_fmt}</td>
                        </tr>
                    `;
                });
                tbody.innerHTML = html;
            }
        })
        .catch(() => {});
}

// Hàm gán giá nhanh vào ô input (+1 bước giá, +2 bước giá...)
function setQuickBid(amount) {
    const bidInput = document.getElementById('input-gia-dat');
    if (bidInput) {
        bidInput.value = amount;
        bidInput.focus();
    }
}
