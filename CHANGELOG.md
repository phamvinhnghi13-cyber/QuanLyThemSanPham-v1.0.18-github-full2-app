# Lịch sử phát triển (v1.0.0 → v1.0.18)

## v1.0.18 (19/12/2026)
- Nâng cấp trình soạn thảo **Thông số kỹ thuật** lên đầy đủ thanh công cụ 2 hàng (giống **Mô tả ngắn**): tiêu đề, đoạn, in đậm/nghiêng, danh sách, trích dẫn, căn lề, liên kết, kẻ ngang, gạch ngang chữ, cỡ chữ, màu chữ, dán thuần, xóa định dạng, tô nền, hoàn tác/làm lại và hướng dẫn.
- Bổ sung cơ chế giữ vùng chọn (`saveSpecSelection`/`restoreSpecSelection`) ổn định trên màn hình cảm ứng điện thoại.
- Thêm tab **▶ Video YouTube** ở cuối mục **Dữ liệu sản phẩm** (hỗ trợ link thường, `youtu.be`, Shorts, Live, Embed, ID 11 ký tự, `<iframe>`), xem trước 16:9 và chèn không trùng lặp khi đồng bộ WooCommerce.
- Đổi nhãn nút `Tải từ Web` trong Danh mục thành `↻ Đồng bộ`.
- Bổ sung bộ **Xuất gói ZIP đầy đủ offline** (`QuanLyThemSanPham-v1.0.18-full.zip`).

## v1.0.17
- Bổ sung tab **Liên hệ** với nút gọi điện, Zalo, Website, Google Maps, sao chép SĐT, soạn tin nhắn nhanh và chỉnh sửa thông tin dành riêng cho Admin.
- Thu gọn mặc định thẻ **WPCode Page Scripts** (chỉ mở khi nhấn).
- Gỡ bỏ nút/cụm từ `Quản trị Admin` khỏi cuối tab Cài đặt (chỉ mở khóa khi chạm 7 lần vào logo hoặc thao tác xóa sản phẩm).

## v1.0.16
- Chỉ hiển thị nhãn `● Online` trên thanh tiêu đề khi thực sự kết nối thành công với WooCommerce API.
- Đổi nhãn thương hiệu trên thanh tiêu đề thành `Quản Lý & Thêm Sản Phẩm` và tối ưu hiển thị màn hình nhỏ.

## v1.0.15
- Thêm thanh **chạy chữ cuối app** trong suốt, tự cân chỉnh độ rõ chữ trên nền sáng/tối.
- Tắt mặc định nhãn `"Thông báo"` để dòng chữ chạy trải toàn chiều rộng.
- Ẩn mục cài đặt chạy chữ khỏi tab Cài đặt khi chưa mở khóa Admin.

## v1.0.14
- Sửa lỗi khai báo mảng `meta` trong `pushProductToWeb()` và bổ sung cụm hàm nén/hiển thị ảnh (`compressImage`, `handleFeaturedImage`, `renderFeaturedImage`, `removeFeaturedImage`).
- Khôi phục toàn bộ CSS bố cục 2 cột, 9 tab Dữ liệu sản phẩm và trình soạn thảo.

## v1.0.13
- Nút **Đăng** đổi sang màu xanh lá (`✓ Đã đăng`) khi đăng/cập nhật sản phẩm thành công.
- Cấp quyền Admin cho thao tác xóa sản phẩm trên App & Web.
- Tự động tạo **mã SKU** theo dạng `SKU-` + chữ cái đầu tên sản phẩm (in hoa, bỏ dấu tiếng Việt).

## v1.0.12
- Thêm thẻ **Màu nền ứng dụng** (chỉ đổi nền app, giữ nguyên thanh tiêu đề): 11 mẫu nhanh + bộ chọn màu tự do + tự động đổi giao diện sáng/tối theo độ sáng nền.
- Lược bỏ ô dán URL, ghi chú APK/hosting và 4 mẫu màu dư trong thẻ **Hình nền thanh tiêu đề** (giữ mẫu nhanh **Sen**).

## v1.0.0 – v1.0.11
- Khởi tạo ứng dụng quản lý sản phẩm WooCommerce một tệp `index.html`, giao diện Sen Tháp Mười 160px, đồng hồ & thời tiết Tháp Mười (Open-Meteo).
- Hoàn thiện Album hình ảnh, 19 danh mục sản phẩm Pin/Solar, dự phòng API `wc/v3 → wc/v2 → wc/v1`, WPCode PHP Helper và khóa Admin PIN (`123456`).
