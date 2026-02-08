# Hướng Dẫn Chức Năng Báo Cáo Học Viên

## Tổng Quan

Chức năng báo cáo học viên cung cấp một giao diện toàn diện để theo dõi, phân tích và đánh giá hiệu suất của học viên. Bao gồm dữ liệu về chuyên cần, điểm số, tiến bộ học tập và các khuyến cáo được cá nhân hóa.

## Các Tính Năng Chính

### 1. **Chọn Lớp và Học Viên**

- Chọn lớp học từ danh sách các lớp hoạt động
- Chọn học viên từ danh sách học viên trong lớp
- Hiển thị thông tin cơ bản: tên, lớp, phụ huynh, SĐT

### 2. **Tóm Tắt Toàn Diện**

Hiển thị 4 chỉ số chính:

- **Điểm Trung Bình**: Điểm trung bình tất cả các bài kiểm tra
- **Chuyên Cần**: Tỉ lệ có mặt của học viên (%)
- **Xu Hướng**: Thể hiện chiều hướng học tập (tiến bộ/tụt lùi/ổn định)
- **Đánh Giá Chung**: Xuất sắc/Tốt/Bình thường/Cần hỗ trợ

### 3. **Báo Cáo Chuyên Cần**

- **Thống kê tóm tắt**:
    - Tổng số buổi học
    - Số buổi có mặt (màu xanh)
    - Số buổi vắng mặt (màu đỏ)
    - Tỉ lệ chuyên cần (%)

- **Biểu đồ theo tháng**: Hiển thị xu hướng chuyên cần qua các tháng (Có mặt/Vắng mặt/Đi muộn)

- **Bảng chi tiết**: Danh sách toàn bộ buổi học kèm trạng thái và ghi chú

### 4. **Báo Cáo Điểm Số**

- **Thống kê tóm tắt**:
    - Tổng số điểm đạt được
    - Điểm trung bình
    - Điểm cao nhất
    - Điểm thấp nhất

- **Biểu đồ phân bố điểm**:
    - Thang điểm 0-10:
        - Xuất sắc: > 9 (xanh)
        - Giỏi: 8-9 (xanh biển)
        - Khá: 6.5-7.9 (vàng)
        - Trung bình: 5-6.4 (cam)
        - Yếu: < 5 (đỏ)

- **Biểu đồ tiến bộ (30 ngày)**: Đường biểu đồ thể hiện xu hướng điểm số gần đây

- **Bảng chi tiết**: Danh sách tất cả điểm kèm ngày, giáo viên, lớp, ghi chú

### 5. **Tiến Bộ Học Tập**

- **Tóm tắt tiến bộ**:
    - Xu hướng chung (Tiến bộ/Tụt lùi/Ổn định)
    - Điểm trung bình (60 ngày)
    - Chuyên cần (60 ngày)

- **Biểu đồ tiến bộ điểm (tuần)**:
    - Theo dõi điểm trung bình theo tuần
    - Các điểm được tô màu dựa trên xu hướng
    - Xanh: Tiến bộ, Đỏ: Tụt lùi, Xám: Ổn định

- **Biểu đồ chuyên cần (tuần)**:
    - Cột: Số buổi có mặt/vắng mặt
    - Đường: Tỉ lệ chuyên cần (%)

- **Phân tích chi tiết**: Mô tả xu hướng gần nhất

- **Hướng dẫn đọc biểu đồ**: Giải thích ý nghĩa các mũi tên

### 6. **Khuyến Cáo**

- **Khuyến cáo cá nhân hóa**:
    - Dựa trên điểm số và chuyên cần
    - Các đề xuất cải thiện cụ thể

- **Phân tích chi tiết**:
    - Phân tích điểm số: So sánh với các tiêu chí
    - Phân tích chuyên cần: Đánh giá mức độ tham gia

- **Hướng dẫn cải thiện**:
    - Cách cải thiện điểm số
    - Cách cải thiện chuyên cần

### 7. **Tính Năng Bổ Sung**

- **Xem Tóm Tắt Lớp**: Hiển thị bảng so sánh tất cả học viên trong lớp
- **Tải Báo Cáo**: Xuất dữ liệu sang file CSV

## Các API Endpoint

### Lấy Dữ Liệu

```
GET /api/student-report/students-by-class?class_id={id}
GET /api/student-report/attendance?student_id={id}
GET /api/student-report/grades?student_id={id}
GET /api/student-report/progress?student_id={id}
GET /api/student-report/comprehensive-summary?student_id={id}
GET /api/student-report/detailed-report?student_id={id}
GET /api/student-report/class-summary?class_id={id}
```

## Luồng Hoạt Động

1. **Truy cập trang**: `/student-report`
2. **Chọn lớp**: Dropdown sẽ cập nhật danh sách học viên
3. **Chọn học viên**: Tự động tải toàn bộ dữ liệu báo cáo
4. **Xem báo cáo**: Chuyển đổi giữa các tab để xem các loại báo cáo khác nhau
5. **Export/Share**: Tải báo cáo hoặc xem tóm tắt lớp

## Tiêu Chí Đánh Giá

### Đánh Giá Chung

- **Xuất sắc**: Điểm ≥ 8 AND Chuyên cần ≥ 90%
- **Tốt**: Điểm ≥ 7 AND Chuyên cần ≥ 80%
- **Bình thường**: Điểm ≥ 5 AND Chuyên cần ≥ 70%
- **Cần hỗ trợ**: Các tiêu chí khác

### Xu Hướng (Tuần)

- **Tiến bộ**: ↑ Nếu so với tuần trước +2 điểm trở lên
- **Tụt lùi**: ↓ Nếu so với tuần trước -2 điểm trở lên
- **Ổn định**: ← Nếu thay đổi từ -1 đến +1 điểm

## Bộ Nhớ Cache

Dữ liệu tóm tắt toàn diện được lưu vào cache trong 1 giờ để cải thiện hiệu suất:

- Cache key: `student_report_{student_id}_{date}`
- Tự động xóa cache nếu ngày thay đổi

## Hỗ Trợ Người Dùng

- Tất cả các biểu đồ đều có thể phóng to/thu nhỏ
- Các tab tự động cập nhật biểu đồ khi chuyển đổi
- Có thông báo lỗi nếu dữ liệu không thể tải
- Placeholder text hướng dẫn người dùng

## Ghi Chú

- Dữ liệu được làm mới mỗi 1 giờ từ cache
- Điểm số và chuyên cần được tính từ các bảng Grade và Attendance
- Xu hướng được tính toán tự động dựa trên dữ liệu 60 ngày gần nhất
- Tất cả ngày giờ được hiển thị theo định dạng d/m/Y H:i
