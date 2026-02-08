        <x-layout bodyClass="g-sidenav-show bg-gray-200">

            @push('css')
                <link rel="stylesheet" href="{{ asset('css/user-management-forms.css') }}">
                <link rel="stylesheet" href="{{ asset('css/design-system-buttons.css') }}">
            @endpush

            <x-navbars.sidebar activePage="user-management"></x-navbars.sidebar>
            <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
                <!-- Navbar -->
                <x-navbars.navs.auth titlePage="User Management"></x-navbars.navs.auth>
                <!-- End Navbar -->
                <div class="container-fluid py-4">
                    <div class="row">
                        <div class="col-12">
                            <div class="card my-4">
                                <div class="me-3 my-3 text-end">
                                    <button type="button" class="btn bg-gradient-dark mb-0" data-bs-toggle="modal" data-bs-target="#userModal" onclick="resetForm()">
                                        <i class="material-icons text-sm">add</i>&nbsp;&nbsp;Add New User
                                    </button>
                                </div>
                                <div class="card-body px-0 pb-2">
                                    <!-- Thông báo thành công -->
                                    @if (session('success'))
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            {{ session('success') }}
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                    @endif

                                    <!-- Thông báo lỗi -->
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
                                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">NAME</th>
                                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">EMAIL</th>
                                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">ROLE</th>
                                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">CREATION DATE</th>
                                                    <th class="text-secondary opacity-7"></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($users as $user)
                                                    <tr>
                                                        <td class="ps-4">
                                                            <span class="text-xs font-weight-bold">{{ $user->id }}</span>
                                                        </td>
                                                        <td class="ps-2">
                                                            <span class="text-xs font-weight-bold">{{ $user->name }}</span>
                                                        </td>
                                                        <td class="text-center">
                                                            <span class="text-xs font-weight-bold">{{ $user->email }}</span>
                                                        </td>
                                                        <td class="text-center">
                                                            <span class="badge bg-gradient-{{ $user->role == 'admin' ? 'danger' : ($user->role == 'giao_vien' ? 'success' : 'info') }}">
                                                                {{ ucfirst($user->role) }}
                                                            </span>
                                                        </td>
                                                        <td class="text-center">
                                                            <span class="text-xs font-weight-bold">{{ $user->created_at->format('d/m/Y') }}</span>
                                                        </td>
                                                        <td class="text-center">
                                                            <div class="btn-group-action">
                                                                <button type="button" class="btn btn-action btn-edit btn-icon" data-bs-toggle="modal" data-bs-target="#userModal" onclick="editUser({{ $user->id }}, '{{ addslashes($user->name) }}', '{{ addslashes($user->email) }}')" title="Chỉnh sửa">
                                                                    <i class="material-icons">edit</i>
                                                                </button>
                                                                <button type="button" class="btn btn-action btn-delete btn-icon" data-bs-toggle="modal" data-bs-target="#deleteModal" onclick="confirmDelete({{ $user->id }})" title="Xóa">
                                                                    <i class="material-icons">close</i>
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="7" class="text-center py-4">Không có người dùng nào.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Phân trang 10 bản ghi/trang -->
                                    <div class="d-flex justify-content-center mt-4">
                                        {{ $users->links('pagination::bootstrap-5') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <x-footers.auth></x-footers.auth>
                </div>
            </main>
            <x-plugins></x-plugins>

            <!-- Modal Add/Edit User -->
            <div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="userModalLabel">Thêm Người dùng Mới</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="userForm" method="POST">
                            @csrf
                            <input type="hidden" name="_method" id="methodField" value="POST">
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Tên</label>
                                    <input type="text" class="form-control" name="name" id="name" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email" id="email" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Mật khẩu (bỏ trống nếu không sửa)</label>
                                    <input type="password" class="form-control" name="password" id="password">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Xác nhận mật khẩu</label>
                                    <input type="password" class="form-control" name="password_confirmation" id="password_confirmation">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Vai trò</label>
                                    <select class="form-control" name="role" id="role">
                                        <option value="admin">Admin</option>
                                        <option value="giao_vien">Giáo viên</option>
                                        <option value="hoc_vien">Học viên</option>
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

            <!-- Modal Confirm Delete -->
            <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="deleteModalLabel">Xác nhận xóa</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            Bạn có chắc chắn muốn xóa người dùng này không?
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

            <!-- JS xử lý modal -->
            @push('js')
            <script>
                function resetForm() {
                    document.getElementById('userForm').action = "{{ route('users.store') }}";
                    document.getElementById('methodField').value = 'POST';
                    document.getElementById('name').value = '';
                    document.getElementById('email').value = '';
                    document.getElementById('password').value = '';
                    document.getElementById('password_confirmation').value = '';
                    document.getElementById('userModalLabel').textContent = 'Thêm Người dùng Mới';
                }

                function editUser(id, name, email) {
                    document.getElementById('userForm').action = "{{ url('users') }}/" + id;
                    document.getElementById('methodField').value = 'PUT';
                    document.getElementById('name').value = name;
                    document.getElementById('email').value = email;
                    document.getElementById('password').value = '';
                    document.getElementById('password_confirmation').value = '';
                    document.getElementById('userModalLabel').textContent = 'Sửa Người dùng';
                }

                function confirmDelete(id) {
                    document.getElementById('deleteForm').action = "{{ url('users') }}/" + id;
                }
            </script>
            @endpush

        </x-layout>