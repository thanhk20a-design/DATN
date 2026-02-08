<x-layout bodyClass="g-sidenav-show bg-gray-200">

    @push('css')
        <link rel="stylesheet" href="{{ asset('css/user-management-forms.css') }}">
        <link rel="stylesheet" href="{{ asset('css/design-system-buttons.css') }}">
    @endpush

    <x-navbars.sidebar activePage="student-management"></x-navbars.sidebar>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-navbars.navs.auth titlePage="Quản lý Học viên"></x-navbars.navs.auth>

        <div class="container-fluid py-4">
            <div class="row">
                <div class="col-12">
                    <div class="card my-4">
                        <div class="me-3 my-3 text-end">
                            <button type="button" class="btn bg-gradient-dark mb-0" data-bs-toggle="modal" data-bs-target="#studentModal" onclick="resetForm()">
                                <i class="material-icons text-sm">add</i>&nbsp;&nbsp;Thêm Học viên
                            </button>
                        </div>

                        <div class="card-body px-0 pb-2">
                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif
                            @if ($errors->any())
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            <div class="table-responsive p-0">
                                <table class="table align-items-center mb-0">
                                    <thead>
                                        <tr>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">ID</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">HỌ TÊN</th>
                                            <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">GIỚI TÍNH</th>
                                            <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">NGÀY SINH</th>
                                            <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">SĐT PHỤ HUYNH</th>
                                            <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">TÀI KHOẢN</th>
                                            <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">MẬT KHẨU</th>
                                            <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">ROLE</th>
                                            <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">TRẠNG THÁI</th>
                                            <th class="text-secondary opacity-7"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($students as $student)
                                            <tr>
                                                <td class="ps-4">
                                                    <span class="text-xs font-weight-bold">{{ $student->id }}</span>
                                                </td>
                                                <td class="ps-2">
                                                    <span class="text-xs font-weight-bold">{{ $student->full_name }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-gradient-{{ $student->gender == 'male' ? 'info' : ($student->gender == 'female' ? 'danger' : 'secondary') }}">
                                                        {{ $student->gender ? \App\Helpers\TranslationHelper::genderToVietnamese($student->gender) : 'N/A' }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="text-xs font-weight-bold">{{ $student->date_of_birth ? $student->date_of_birth->format('d/m/Y') : '-' }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="text-xs font-weight-bold">{{ $student->parent_phone ?? '-' }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="text-xs font-weight-bold">{{ $student->user->username ?? '-' }}</span>
                                                </td>
                                                <td class="text-center">
                                                    @if($student->user)
                                                        @if(\Illuminate\Support\Facades\Hash::check('12345678', $student->user->password))
                                                            <span class="text-xs font-weight-bold">12345678</span>
                                                        @else
                                                            <span class="text-xs">-</span>
                                                        @endif
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <span class="text-xs font-weight-bold">{{ $student->role ? ($student->role == 'hoc_vien' ? 'Học viên' : ucfirst($student->role)) : '-' }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-gradient-{{ $student->status == 'active' ? 'success' : 'secondary' }}">
                                                        {{ \App\Helpers\TranslationHelper::statusToVietnamese($student->status) }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <div class="btn-group-action">
                                                        <button type="button" class="btn btn-action btn-edit btn-icon" data-bs-toggle="modal" data-bs-target="#studentModal"
                                                           onclick="editStudent({{ $student->id }}, '{{ addslashes($student->full_name) }}', '{{ $student->parent_phone ?? '' }}', '{{ $student->gender ?? '' }}', '{{ $student->date_of_birth ?? '' }}', '{{ addslashes($student->parent_name ?? '') }}', '{{ addslashes($student->address ?? '') }}', '{{ $student->role ?? '' }}')" title="Chỉnh sửa">
                                                            <i class="material-icons">edit</i>
                                                        </button>
                                                        <button type="button" class="btn btn-action btn-delete btn-icon" data-bs-toggle="modal" data-bs-target="#deleteModal"
                                                                onclick="confirmDelete({{ $student->id }})" title="Xóa">
                                                            <i class="material-icons">close</i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="10" class="text-center py-4">Chưa có học viên nào.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex justify-content-center mt-4">
                                {{ $students->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <x-footers.auth></x-footers.auth>
        </div>
    </main>
    <x-plugins></x-plugins>

    <!-- Modal Add/Edit -->
    <div class="modal fade" id="studentModal" tabindex="-1" aria-labelledby="studentModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="studentModalLabel">Thêm Học viên Mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="studentForm" method="POST">
                    @csrf
                    <input type="hidden" name="_method" id="methodField" value="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Họ và tên <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="full_name" id="full_name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Giới tính</label>
                            <select class="form-select" name="gender" id="gender">
                                <option value="">-- Chọn giới tính --</option>
                                <option value="male">Nam</option>
                                <option value="female">Nữ</option>
                                <option value="other">Khác</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Ngày sinh</label>
                            <input type="date" class="form-control" name="date_of_birth" id="date_of_birth">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Số điện thoại phụ huynh</label>
                            <input type="text" class="form-control" name="parent_phone" id="parent_phone">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tên phụ huynh</label>
                            <input type="text" class="form-control" name="parent_name" id="parent_name">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Địa chỉ</label>
                            <input type="text" class="form-control" name="address" id="address">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Vai trò</label>
                            <select class="form-select" name="role" id="role">
                                <option value="">-- Chọn vai trò --</option>
                                <option value="hoc_vien">Học viên</option>
                                <option value="giao_vien">Giáo viên</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                        <button type="submit" class="btn btn-primary">Lưu</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Xóa -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Xác nhận xóa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Bạn có chắc chắn muốn xóa học viên này không?
                </div>
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-danger">Xóa</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('js')
    <script>
        function resetForm() {
            document.getElementById('studentForm').action = "{{ route('students.store') }}";
            document.getElementById('methodField').value = 'POST';
            document.getElementById('full_name').value = '';
            document.getElementById('gender').value = '';
            document.getElementById('date_of_birth').value = '';
            document.getElementById('parent_phone').value = '';
            document.getElementById('parent_name').value = '';
            document.getElementById('address').value = '';
            document.getElementById('role').value = '';
            document.getElementById('studentModalLabel').textContent = 'Thêm Học viên Mới';
        }

        function editStudent(id, full_name, parent_phone, gender, date_of_birth, parent_name, address, role) {
            document.getElementById('studentForm').action = "{{ url('students') }}/" + id;
            document.getElementById('methodField').value = 'PUT';
            document.getElementById('full_name').value = full_name;
            document.getElementById('gender').value = gender || '';
            document.getElementById('date_of_birth').value = date_of_birth || '';
            document.getElementById('parent_phone').value = parent_phone || '';
            document.getElementById('parent_name').value = parent_name || '';
            document.getElementById('address').value = address || '';
            document.getElementById('role').value = role || '';
            document.getElementById('studentModalLabel').textContent = 'Sửa Thông tin Học viên';
        }

        function confirmDelete(id) {
            document.getElementById('deleteForm').action = "{{ url('students') }}/" + id;
        }

        async function resetUserPassword(userId, name) {
            if (!confirm('Tạo mật khẩu tạm cho ' + name + '?')) return;
            const token = '{{ csrf_token() }}';
            try {
                const res = await fetch(`{{ url('/admin/users') }}/${userId}/reset-password`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token,
                    },
                    body: JSON.stringify({})
                });
                const data = await res.json();
                if (res.ok) {
                    try { await navigator.clipboard.writeText(data.password); } catch(e) {}
                    alert('Mật khẩu tạm: ' + data.password + '\n(Đã copy vào clipboard nếu được cho phép)');
                } else {
                    alert('Lỗi khi tạo mật khẩu: ' + (data.message || res.statusText));
                }
            } catch (e) {
                alert('Lỗi mạng: ' + e.message);
            }
        }
    </script>
    @endpush
</x-layout>