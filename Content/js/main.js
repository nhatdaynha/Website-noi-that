/**
 * Tiện ích chung cho Front-end (main.js)
 */

document.addEventListener('DOMContentLoaded', function () {
    // Tự động đóng alert sau 4s
    const alerts = document.querySelectorAll('.alert-auto-dismiss');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        }, 4000);
    });
});

// Thêm vào giỏ hàng nhanh bằng AJAX
function quickAddToCart(productId) {
    fetch('index.php?action=cart&act=add_ajax', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'id_sanpham=' + encodeURIComponent(productId) + '&soluong=1'
    })
    .then(res => res.json())
    .then(data => {
        if (data.status) {
            const badge = document.querySelector('.cart-count-badge');
            if (badge) badge.innerText = data.total_count;

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Đã thêm vào giỏ hàng!',
                    showConfirmButton: false,
                    timer: 2000
                });
            } else {
                alert('Đã thêm sản phẩm vào giỏ hàng!');
            }
        }
    })
    .catch(err => {
        console.error(err);
        window.location.href = 'index.php?action=cart&act=add&id=' + productId;
    });
}
