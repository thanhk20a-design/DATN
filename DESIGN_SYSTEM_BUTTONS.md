# 📋 Design System Button - Hệ Thống Thiết Kế Nút Hành Động

## Tổng Quan

Hệ thống thiết kế nút hành động được xây dựng để đồng bộ hóa màu sắc và kiểu dáng của tất cả các nút edit, delete, view... trong ứng dụng. Điều này giúp:

✅ Tạo sự nhất quán về mặt giao diện người dùng  
✅ Giảm thiểu thời gian bảo trì  
✅ Cải thiện trải nghiệm người dùng  
✅ Tuân theo các tiêu chuẩn thiết kế hiện đại

---

## 🎨 Bảng Màu (Color Palette)

| Loại Button         | Mã Màu    | Tên          | Mục Đích            |
| ------------------- | --------- | ------------ | ------------------- |
| **Primary (Edit)**  | `#e91e63` | Pink/Magenta | Chỉnh sửa thông tin |
| **Danger (Delete)** | `#dc3545` | Red          | Xóa dữ liệu         |
| **Success**         | `#66bb6a` | Green        | Xác nhận/Lưu        |
| **Info (View)**     | `#42a5f5` | Blue         | Xem chi tiết        |
| **Warning**         | `#ffa726` | Orange       | Cảnh báo            |
| **Secondary**       | `#90a4ae` | Gray-Blue    | Tùy chọn khác       |

---

## 📦 Các Tệp Liên Quan

### CSS Files

- `resources/css/design-system-buttons.css` - CSS nguồn cho phát triển
- `public/css/design-system-buttons.css` - CSS build cho production

### Components

- `resources/views/components/action-button.blade.php` - Component tái sử dụng cho action buttons

### Layout

- `resources/views/components/layout.blade.php` - Layout chính (đã thêm CSS)

### Blade Templates (Đã Cập Nhật)

- `resources/views/pages/laravel-examples/student-management.blade.php`
- `resources/views/pages/laravel-examples/teacher-management.blade.php`
- `resources/views/pages/laravel-examples/subject.blade.php`
- `resources/views/pages/laravel-examples/user-management.blade.php`
- `resources/views/pages/laravel-examples/class.blade.php`

---

## 🚀 Cách Sử Dụng

### Phương Pháp 1: Sử Dụng HTML trực tiếp (Hiện Tại)

```html
<!-- Edit Button -->
<button
    type="button"
    class="btn btn-action btn-edit btn-icon"
    data-bs-toggle="modal"
    data-bs-target="#editModal"
    onclick="editFunction(id)"
    title="Chỉnh sửa"
>
    <i class="material-icons">edit</i>
</button>

<!-- Delete Button -->
<button
    type="button"
    class="btn btn-action btn-delete btn-icon"
    data-bs-toggle="modal"
    data-bs-target="#deleteModal"
    onclick="deleteFunction(id)"
    title="Xóa"
>
    <i class="material-icons">close</i>
</button>

<!-- View Button -->
<button
    type="button"
    class="btn btn-action btn-view btn-icon"
    onclick="viewDetails(id)"
    title="Xem chi tiết"
>
    <i class="material-icons">visibility</i>
</button>

<!-- Success Button -->
<button
    type="button"
    class="btn btn-action btn-success btn-icon"
    onclick="confirmAction(id)"
    title="Xác nhận"
>
    <i class="material-icons">check_circle</i>
</button>

<!-- Warning Button -->
<button
    type="button"
    class="btn btn-action btn-warning btn-icon"
    onclick="warnAction(id)"
    title="Cảnh báo"
>
    <i class="material-icons">warning</i>
</button>

<!-- Secondary Button -->
<button
    type="button"
    class="btn btn-action btn-secondary-action btn-icon"
    onclick="moreOptions(id)"
    title="Thêm tùy chọn"
>
    <i class="material-icons">more_horiz</i>
</button>
```

### Phương Pháp 2: Nhóm Button Hành Động

```html
<div class="btn-group-action">
    <button
        type="button"
        class="btn btn-action btn-edit btn-icon"
        data-bs-toggle="modal"
        data-bs-target="#editModal"
        title="Chỉnh sửa"
    >
        <i class="material-icons">edit</i>
    </button>
    <button
        type="button"
        class="btn btn-action btn-delete btn-icon"
        data-bs-toggle="modal"
        data-bs-target="#deleteModal"
        title="Xóa"
    >
        <i class="material-icons">close</i>
    </button>
</div>
```

### Phương Pháp 3: Sử Dụng Component Blade (Tương Lai)

Đã chuẩn bị component `x-action-button` cho sử dụng trong tương lai:

```blade
<!-- Edit Action Button -->
<button type="button" class="btn btn-action btn-edit btn-icon"
        data-bs-toggle="modal" data-bs-target="#studentModal"
        onclick="editStudent({{ $student->id }}, ...)"
        title="Chỉnh sửa">
    <i class="material-icons">edit</i>
</button>
```

---

## 🎯 Các Icon Khả Dụng

Hệ thống sử dụng Material Icons. Các icon phổ biến:

| Icon           | Tên          | Sử Dụng                  |
| -------------- | ------------ | ------------------------ |
| `edit`         | Edit         | Chỉnh sửa                |
| `close`        | Close/Delete | Xóa                      |
| `delete`       | Delete       | Xóa (thay thế cho close) |
| `visibility`   | View         | Xem chi tiết             |
| `check_circle` | Success      | Xác nhận                 |
| `warning`      | Warning      | Cảnh báo                 |
| `info`         | Info         | Thông tin                |
| `more_horiz`   | More Options | Thêm tùy chọn            |
| `edit_note`    | Edit Note    | Chỉnh sửa ghi chú        |

Tham khảo thêm: https://fonts.google.com/icons?icon.set=Material+Icons

---

## 🔧 CSS Variables

Các biến CSS có thể tùy chỉnh trong `:root`:

```css
:root {
    /* Button Colors */
    --btn-primary-color: #e91e63;
    --btn-success-color: #66bb6a;
    --btn-danger-color: #dc3545;
    --btn-warning-color: #ffa726;
    --btn-info-color: #42a5f5;
    --btn-secondary-color: #90a4ae;

    /* Button Settings */
    --btn-border-radius: 8px;
    --btn-transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
```

---

## 💫 Tính Năng

### 1. **Hover Effect**

- Thay đổi màu nhạt hơn
- Di chuyển nút lên 2px
- Thay đổi màu chữ

### 2. **Active State**

- Màu sắc đậm hơn
- Nút trở lại vị trí bình thường

### 3. **Disabled State**

- Độ mờ 50%
- Không thể click

### 4. **Accessibility**

- Focus visible outline
- Keyboard navigation hỗ trợ
- Dark mode support

### 5. **Responsive**

- Thích ứng với màn hình nhỏ
- Điều chỉnh kích thước icon

---

## 📝 Lớp CSS Chính

```css
/* Base Class */
.btn-action              /* Base action button styling */
.btn-icon                /* Icon button styling */
.btn-group-action        /* Group multiple action buttons */

/* Color Classes */
.btn-edit               /* Primary color - #e91e63 */
.btn-delete             /* Danger color - #dc3545 */
.btn-view               /* Info color - #42a5f5 */
.btn-success            /* Success color - #66bb6a */
.btn-warning            /* Warning color - #ffa726 */
.btn-secondary-action   /* Secondary color - #90a4ae */
```

---

## 📊 So Sánh: Trước và Sau

### ❌ Phương Thức Cũ (Không Đồng Bộ)

```html
<!-- Inconsistent styling -->
<a href="javascript:;" class="btn btn-link text-primary btn-icon">
    <i class="material-icons">edit</i>
</a>
<button class="btn btn-link text-danger btn-icon">
    <i class="material-icons">close</i>
</button>
```

### ✅ Phương Thức Mới (Đồng Bộ)

```html
<!-- Consistent design system -->
<div class="btn-group-action">
    <button class="btn btn-action btn-edit btn-icon" title="Chỉnh sửa">
        <i class="material-icons">edit</i>
    </button>
    <button class="btn btn-action btn-delete btn-icon" title="Xóa">
        <i class="material-icons">close</i>
    </button>
</div>
```

---

## 🔄 Cập Nhật Các Tệp

Các tệp Blade sau đã được cập nhật để sử dụng hệ thống thiết kế mới:

### ✅ Đã Cập Nhật

1. `student-management.blade.php` - Nút edit/delete cho học viên
2. `teacher-management.blade.php` - Nút edit/delete cho giáo viên
3. `subject.blade.php` - Nút edit/delete cho môn học
4. `user-management.blade.php` - Nút edit/delete cho người dùng
5. `class.blade.php` - Nút edit/delete cho lớp học

### 📋 Cần Cập Nhật (Nếu Có)

- Các tệp Blade khác có chứa các nút hành động

---

## 🎓 Hướng Dẫn Bảo Trì

### Thêm Button Loại Mới

1. Thêm CSS class mới trong `design-system-buttons.css`:

```css
.btn-custom {
    background-color: transparent;
    color: var(--btn-custom-color);
}

.btn-custom:hover {
    background-color: rgba(...);
    color: var(--btn-custom-dark);
    transform: translateY(-2px);
}
```

2. Thêm biến CSS trong `:root`:

```css
--btn-custom-color: #your-color;
--btn-custom-dark: #darker-shade;
```

3. Sử dụng trong template:

```html
<button class="btn btn-action btn-custom btn-icon">
    <i class="material-icons">icon-name</i>
</button>
```

### Tùy Chỉnh Màu

Chỉ cần thay đổi giá trị CSS variable:

```css
:root {
    --btn-primary-color: #your-new-color;
}
```

---

## 🧪 Testing Checklist

- [ ] Edit buttons hiển thị đúng màu pink/magenta
- [ ] Delete buttons hiển thị đúng màu đỏ
- [ ] Hover effect hoạt động (đổi màu, dịch lên)
- [ ] Active state hoạt động
- [ ] Disabled state hoạt động
- [ ] Responsive trên mobile
- [ ] Icon hiển thị đúng
- [ ] Tooltip hiển thị khi hover
- [ ] Modal mở đúng khi click
- [ ] Dark mode hỗ trợ

---

## 📚 Tài Liệu Liên Quan

- Material Icons: https://fonts.google.com/icons
- CSS Variables: https://developer.mozilla.org/en-US/docs/Web/CSS/--*
- Bootstrap Buttons: https://getbootstrap.com/docs/5.0/components/buttons/

---

## 📞 Liên Hệ & Hỗ Trợ

Nếu có câu hỏi hoặc cần hỗ trợ về hệ thống thiết kế nút, vui lòng kiểm tra:

1. Tệp CSS: `resources/css/design-system-buttons.css`
2. Component: `resources/views/components/action-button.blade.php`
3. Blade templates trong `resources/views/pages/laravel-examples/`

---

**Cập Nhật lần cuối:** Tháng 2 năm 2026  
**Phiên bản:** 1.0.0  
**Trạng thái:** ✅ Production Ready
