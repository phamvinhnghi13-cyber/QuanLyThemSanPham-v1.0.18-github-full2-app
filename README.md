# Quản Lý & Thêm Sản Phẩm WooCommerce (v1.0.18)

![Version](https://img.shields.io/badge/version-v1.0.18-2271b1?style=flat-square)
![Platform](https://img.shields.io/badge/platform-PWA%20%7C%20Mobile%20Web%20%7C%20GitHub%20Pages-16a34a?style=flat-square)
![WooCommerce](https://img.shields.io/badge/WooCommerce-REST%20API%20v3%2Fv2%2Fv1-7f54b3?style=flat-square)

Ứng dụng Web/PWA tối ưu cho di động dùng để **thêm mới, chỉnh sửa và đồng bộ sản phẩm 2 chiều với WooCommerce**, phát triển bởi **Mr. Nghi - Linh Kiện Pin Tháp Mười**.

---

## Tính năng nổi bật (v1.0.18)

* **Thanh tiêu đề Sen Tháp Mười (160px):** Hiển thị đồng hồ, thời tiết Tháp Mười (Open-Meteo), nút **Đăng** tự đổi xanh lá (`✓ Đã đăng`) khi đẩy thành công và nhãn **`● Online`** chỉ xuất hiện khi kết nối API WooCommerce thành công.
* **Trình sửa sản phẩm 10 tab chuẩn WooCommerce:**
  * Tự động điền mã **`SKU-`** theo chữ cái đầu của tên sản phẩm (in hoa, không dấu).
  * Trình soạn thảo 2 hàng đầy đủ cho cả **Mô tả ngắn** và **Thông số kỹ thuật** (`_lkptm_tech_specs`), hỗ trợ giữ vùng chọn trên màn hình cảm ứng.
  * Tab **▶ Video YouTube** hỗ trợ dán link thường, `youtu.be`, Shorts, Live, Embed, ID 11 ký tự hoặc `<iframe>`, xem trước 16:9 và chèn không trùng lặp khi cập nhật.
  * **WPCode Page Scripts** thu gọn mặc định (chạm để mở).
  * Nén và đồng bộ **Ảnh đại diện + Album hình ảnh** trực tiếp lên WordPress Media Library.
  * 19 danh mục Pin/Solar mặc định kèm nút **`↻ Đồng bộ`** ánh xạ ID thật từ WooCommerce.
* **Giao diện & Tiện ích:**
  * Đổi **Màu nền ứng dụng** (11 mẫu nhanh + chọn màu tự do, tự chỉnh tương phản sáng/tối) mà vẫn giữ nguyên thanh tiêu đề.
  * Thanh **chạy chữ cuối app** trong suốt (tắt mặc định nhãn *"Thông báo"*, ẩn cài đặt khi chưa mở khóa Admin).
  * Tab **Liên hệ** tích hợp Gọi ngay, Zalo, Website, Google Maps, sao chép SĐT và soạn tin nhắn nhanh.
  * Bộ **Xuất gói ZIP offline** ngay trong tab Cài đặt.
* **Bảo mật Admin:**
  * Mã PIN mặc định: `123456` (khuyến nghị đổi ngay sau khi mở khóa).
  * Chạm nhanh **7 lần vào logo ứng dụng** (hoặc bấm nút **🗑** xóa sản phẩm) để mở khóa Admin (tự động khóa lại sau 10 phút).

---

## Cấu trúc kho lưu trữ (Repository)

```text
├── .github/
│   └── workflows/
│       └── deploy-pages.yml   # Tự động xuất bản lên GitHub Pages khi push
├── icons/
│   ├── header-bg.webp         # Hình nền Sen Tháp Mười mặc định
│   ├── icon-192.png           # Biểu tượng PWA 192x192
│   ├── icon-512.png           # Biểu tượng PWA 512x512
│   └── ic_launcher_512.png    # Biểu tượng đóng gói APK
├── .gitignore                 # Loại trừ file backup/key nhạy cảm
├── .nojekyll                  # Tắt Jekyll để GitHub Pages chạy tức thì
├── 404.html                   # Tự chuyển hướng về index.html
├── CHANGELOG.md               # Lịch sử phiên bản v1.0.0 → v1.0.18
├── CNAME.example              # Mẫu cấu hình tên miền riêng (tùy chọn)
├── LICENSE                    # Thông tin bản quyền
├── README.md                  # Tài liệu hướng dẫn
├── index.html                 # Mã nguồn ứng dụng đầy đủ
├── manifest.json              # Cấu hình cài đặt PWA
├── sw.js                      # Service Worker lưu đệm offline
└── wpcode-snippet.php         # Mã PHP dán vào WPCode trên WordPress
```

---

## Hướng dẫn đưa lên GitHub & chạy trên GitHub Pages

### Cách 1: Tải trực tiếp trên trình duyệt (Không cần dòng lệnh)
1. Tạo Repository mới trên GitHub (ví dụ: `quan-ly-san-pham`).
2. Giải nén tệp ZIP trên máy tính hoặc điện thoại.
3. Trong Repository mới tạo, bấm **Add file → Upload files**, kéo thả toàn bộ các tệp và thư mục bên trong gói giải nén (bao gồm cả thư mục `icons/` và `.github/`) → bấm **Commit changes**.
4. Vào **Settings → Pages**:
   * Mục **Source**: chọn **GitHub Actions** (hoặc chọn **Deploy from a branch** → nhánh `main` → thư mục `/ (root)` → **Save**).
5. Chờ khoảng 30–60 giây, truy cập link `https://<ten-github-cua-ban>.github.io/<ten-repo>/` và thêm ra màn hình chính điện thoại để dùng như app!

### Cách 2: Đẩy bằng Git CLI
```bash
git init
git add .
git commit -m "Release v1.0.18 - Quan Ly & Them San Pham"
git branch -M main
git remote add origin https://github.com/<USERNAME>/<REPO_NAME>.git
git push -u origin main
```

---

## Cấu hình WordPress & WooCommerce (Chỉ làm 1 lần)

1. Cài plugin **WPCode** trên WordPress → **Code Snippets → Add Snippet → PHP Snippet**.
2. Dán toàn bộ nội dung tệp `wpcode-snippet.php` → bật **Active** → **Save**.
3. Vào **WooCommerce → Cài đặt → Nâng cao → REST API → Thêm khóa** (Quyền: **Đọc/Ghi**).
4. Mở ứng dụng → vào tab **Cài đặt** → nhập **URL Website**, **Consumer Key (`ck_...`)**, **Consumer Secret (`cs_...`)** → bấm **Lưu API** → **Kiểm tra kết nối**.

> **Lưu ý bảo mật:** Khóa API (`ck_...`, `cs_...`) chỉ được lưu cục bộ trong `localStorage` trên trình duyệt của từng thiết bị — **không** lưu trong mã nguồn trên GitHub, nên bạn có thể yên tâm sử dụng Repository công khai hoặc riêng tư.

---

**Copyright © Mr. Nghi - Linh Kiện Pin Tháp Mười**  
Website: [linhkienpinthapmuoi.io.vn](https://linhkienpinthapmuoi.io.vn) • Hotline / Zalo: `0937915712`
