<x-layout bodyClass="g-sidenav-show bg-gray-200">

    @push('css')
        <link rel="stylesheet" href="{{ asset('css/user-management-forms.css') }}">
        <link rel="stylesheet" href="{{ asset('css/design-system-buttons.css') }}">
    @endpush

    <x-navbars.sidebar activePage="teacher-management"></x-navbars.sidebar>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-navbars.navs.auth titlePage="Quản lý Giáo viên"></x-navbars.navs.auth>

        <div class="container-fluid py-4">
            <div class="row">
                <div class="col-12">
                    <div class="card my-4">
                        <div class="me-3 my-3 text-end">
                            <button type="button" class="btn bg-gradient-dark mb-0" data-bs-toggle="modal" data-bs-target="#teacherModal" onclick="resetForm()">
                                <i class="material-icons text-sm">add</i>&nbsp;&nbsp;Thêm Giáo viên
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
                                            <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">SỐ ĐIỆN THOẠI</th>
                                            <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">TÀI KHOẢN</th>
                                            <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">MẬT KHẨU</th>
                                            <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">TRÌNH ĐỘ</th>
                                            <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">KINH NGHIỆM</th>
                                            <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">MÔN DẠY</th>
                                            <th class="text-secondary opacity-7"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($teachers as $teacher)
                                            <tr>
                                                <td class="ps-4">
                                                    <span class="text-xs font-weight-bold">{{ $teacher->id }}</span>
                                                </td>
                                                <td class="ps-2">
                                                    <span class="text-xs font-weight-bold">{{ $teacher->full_name }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-gradient-{{ $teacher->gender == 'male' ? 'info' : ($teacher->gender == 'female' ? 'danger' : 'secondary') }}">
                                                        {{ $teacher->gender ? \App\Helpers\TranslationHelper::genderToVietnamese($teacher->gender) : 'N/A' }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="text-xs font-weight-bold">{{ $teacher->date_of_birth ? $teacher->date_of_birth->format('d/m/Y') : '-' }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="text-xs font-weight-bold">{{ $teacher->phone ?? '-' }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="text-xs font-weight-bold">{{ $teacher->user->username ?? '-' }}</span>
                                                </td>
                                                <td class="text-center">
                                                    @if($teacher->user)
                                                        @if(\Illuminate\Support\Facades\Hash::check('12345678', $teacher->user->password))
                                                            <span class="text-xs font-weight-bold">12345678</span>
                                                        @else
                                                            <span class="text-xs">-</span>
                                                        @endif
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-gradient-info">
                                                        {{ $teacher->qualification ? \App\Helpers\TranslationHelper::qualificationToVietnamese($teacher->qualification) : 'N/A' }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="text-xs font-weight-bold">{{ $teacher->experience ? $teacher->experience . ' năm' : '-' }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="text-xs">{{ $teacher->subjects->pluck('name')->implode(', ') ?: '-' }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <div class="btn-group-action">
                                                        <button type="button" class="btn btn-action btn-edit btn-icon" data-bs-toggle="modal" data-bs-target="#teacherModal"
                                                           onclick="editTeacher({{ $teacher->id }}, '{{ addslashes($teacher->full_name) }}', '{{ $teacher->phone ?? '' }}', '{{ $teacher->email ?? '' }}', '{{ $teacher->gender ?? '' }}', '{{ $teacher->date_of_birth ?? '' }}', '{{ $teacher->address ?? '' }}', '{{ $teacher->qualification ?? '' }}', '{{ $teacher->experience ?? '' }}', {{ json_encode($teacher->subjects->pluck('id')->toArray()) }})" title="Chỉnh sửa">
                                                            <i class="material-icons">edit</i>
                                                        </button>
                                                        <button type="button" class="btn btn-action btn-delete btn-icon" data-bs-toggle="modal" data-bs-target="#deleteModal"
                                                                onclick="confirmDelete({{ $teacher->id }})" title="Xóa">
                                                            <i class="material-icons">close</i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="11" class="text-center py-4">Chưa có giáo viên nào.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex justify-content-center mt-4">
                                {{ $teachers->links('pagination::bootstrap-5') }}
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
    <div class="modal fade" id="teacherModal" tabindex="-1" aria-labelledby="teacherModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="teacherModalLabel">Thêm Giáo viên Mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="teacherForm" method="POST">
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
                            <label class="form-label">Số điện thoại</label>
                            <input type="text" class="form-control" name="phone" id="phone">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" id="email">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Địa chỉ</label>
                            <input type="text" class="form-control" name="address" id="address">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Trình độ</label>
                            <select class="form-select" name="qualification" id="qualification">
                                <option value="">-- Chọn trình độ --</option>
                                <option value="bachelor">Cử nhân</option>
                                <option value="master">Thạc sĩ</option>
                                <option value="doctorate">Tiến sĩ</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kinh nghiệm (năm)</label>
                            <input type="number" class="form-control" name="experience" id="experience" min="0">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Môn dạy</label>
                            <select class="form-select" name="subject_ids[]" id="subject_ids" multiple>
                                @foreach ($subjects as $subject)
                                    <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                                @endforeach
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
                        Bạn có chắc chắn muốn xóa giáo viên này không?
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
            document.getElementById('teacherForm').action = "{{ route('teachers.store') }}";
            document.getElementById('methodField').value = 'POST';
            document.getElementById('full_name').value = '';
            document.getElementById('gender').value = '';
            document.getElementById('date_of_birth').value = '';
            document.getElementById('phone').value = '';
            document.getElementById('email').value = '';
            document.getElementById('address').value = '';
            document.getElementById('qualification').value = '';
            document.getElementById('experience').value = '';
            document.getElementById('subject_ids').value = null;
            document.getElementById('teacherModalLabel').textContent = 'Thêm Giáo viên Mới';
        }

        function editTeacher(id, full_name, phone, email, gender, date_of_birth, address, qualification, experience, subject_ids) {
            document.getElementById('teacherForm').action = "{{ url('teachers') }}/" + id;
            document.getElementById('methodField').value = 'PUT';
            document.getElementById('full_name').value = full_name;
            document.getElementById('phone').value = phone || '';
            document.getElementById('email').value = email || '';
            document.getElementById('gender').value = gender || '';
            document.getElementById('date_of_birth').value = date_of_birth || '';
            document.getElementById('address').value = address || '';
            document.getElementById('qualification').value = qualification || '';
            document.getElementById('experience').value = experience || '';
            
            // Set multiple select values
            const selectElement = document.getElementById('subject_ids');
            selectElement.value = null;
            Array.from(selectElement.options).forEach(option => {
                option.selected = subject_ids.includes(parseInt(option.value));
            });
            
            document.getElementById('teacherModalLabel').textContent = 'Sửa Thông tin Giáo viên';
        }

        function confirmDelete(id) {
            document.getElementById('deleteForm').action = "{{ url('teachers') }}/" + id;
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