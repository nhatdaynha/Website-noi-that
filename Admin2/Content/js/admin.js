/**
 * Javascript xử lý Admin Dashboard (admin.js)
 */

document.addEventListener('DOMContentLoaded', function () {
    // Tự động đóng alert
    const alerts = document.querySelectorAll('.alert-auto-dismiss');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        }, 4000);
    });
});

// Xác nhận xóa bản ghi
function confirmDelete(url, message = 'Bạn có chắc chắn muốn xóa bản ghi này? Thao tác này không thể hoàn tác!') {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Xác nhận xóa?',
            text: message,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d9534f',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Đồng ý xóa',
            cancelButtonText: 'Hủy bỏ'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
    } else {
        if (confirm(message)) {
            window.location.href = url;
        }
    }
}
