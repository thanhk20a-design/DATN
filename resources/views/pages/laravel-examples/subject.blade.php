<x-layout bodyClass="g-sidenav-show bg-gray-200">

    @push('css')
        <link rel="stylesheet" href="{{ asset('css/design-system-buttons.css') }}">
        <link rel="stylesheet" href="{{ asset('css/subject-management-forms.css') }}">
    @endpush

    <x-navbars.sidebar activePage="subject"></x-navbars.sidebar>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-navbars.navs.auth titlePage="Quản lý Môn học"></x-navbars.navs.auth>

        <div class="container-fluid py-4">
            <div class="row">
                <div class="col-12">
                    <div class="card my-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h6>Quản lý Môn học</h6>
                            <button type="button" class="btn bg-gradient-dark mb-0" data-bs-toggle="modal" data-bs-target="#monHocModal" onclick="resetMonHocForm()">
                                <i class="material-icons text-sm">add</i>&nbsp;&nbsp;Thêm Môn học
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
                                            <th class="text-center">ID</th>
                                            <th class="ps-2">Tên môn học</th>
                                            <th class="text-center">Mã môn</th>
                                            <th class="text-center">Mô tả</th>
                                            <th class="text-center">Ngày tạo</th>
                                            <th class="text-center">Thao tác</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($monHocs as $mon)
                                            <tr>
                                                <td class="text-center">
                                                    <span class="text-xs font-weight-bold">#{{ $mon->id }}</span>
                                                </td>
                                                <td class="ps-2">
                                                    <span class="text-xs font-weight-bold">{{ $mon->name }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="text-xs font-weight-bold" style="background-color: #f0f2f5; padding: 4px 8px; border-radius: 4px;">{{ $mon->code }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="text-xs" title="{{ $mon->description ?? '-' }}">{{ Str::limit($mon->description ?? '-', 50) }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="text-xs font-weight-bold">{{ $mon->created_at->format('d/m/Y') }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <div class="btn-group-action">
                                                        <button type="button" class="btn btn-action btn-edit btn-icon" data-bs-toggle="modal" data-bs-target="#monHocModal" onclick="editMonHoc({{ $mon->id }}, '{{ addslashes($mon->name) }}', '{{ addslashes($mon->code) }}', '{{ addslashes($mon->description ?? '') }})" title="Chỉnh sửa">
                                                            <i class="material-icons">edit</i>
                                                        </button>
                                                        <button type="button" class="btn btn-action btn-delete btn-icon" data-bs-toggle="modal" data-bs-target="#deleteMonHocModal" onclick="confirmDeleteMonHoc({{ $mon->id }})" title="Xóa">
                                                            <i class="material-icons">delete</i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center py-4">
                                                    <i class="material-icons" style="font-size: 2.5rem; color: #ccc; margin-bottom: 10px;">library_books</i>
                                                    <p>Không có môn học nào.</p>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <!-- Phân trang -->
                            <div class="d-flex justify-content-center mt-4">
                                {{ $monHocs->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal Add/Edit Môn học -->
    <div class="modal fade" id="monHocModal" tabindex="-1" aria-labelledby="monHocModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="monHocModalLabel">Thêm Môn học</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="monHocForm" method="POST">
                    @csrf
                    <input type="hidden" name="_method" id="monHocMethod" value="POST">
                    <input type="hidden" name="id" id="monHocId">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Tên môn học</label>
                            <input type="text" class="form-control" name="ten_mon" id="ten_mon" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Mã môn học</label>
                            <input type="text" class="form-control" name="ma_mon" id="ma_mon" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Mô tả</label>
                            <textarea class="form-control" name="mo_ta" id="mo_ta" rows="4"></textarea>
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

    <!-- Modal Confirm Delete Môn học -->
    <div class="modal fade" id="deleteMonHocModal" tabindex="-1" aria-labelledby="deleteMonHocLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteMonHocLabel">Xác nhận xóa môn học</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Bạn có chắc chắn muốn xóa môn học này không? (Thao tác không thể hoàn tác)
                </div>
                <form id="deleteMonHocForm" method="POST">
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
        // Reset form khi thêm môn học mới
        function resetMonHocForm() {
            document.getElementById('monHocForm').action = "{{ route('mon-hoc.store') }}";
            document.getElementById('monHocMethod').value = 'POST';
            document.getElementById('monHocId').value = '';
            document.getElementById('ten_mon').value = '';
            document.getElementById('ma_mon').value = '';
            document.getElementById('mo_ta').value = '';
            document.getElementById('monHocModalLabel').textContent = 'Thêm Môn học';
            
            // Reset error styles
            document.getElementById('monHocForm').classList.remove('was-validated');
            document.querySelectorAll('#monHocForm .form-control').forEach(el => {
                el.classList.remove('is-invalid');
            });
        }

        // Populate form khi chỉnh sửa môn học
        function editMonHoc(id, ten_mon, ma_mon, mo_ta) {
            document.getElementById('monHocForm').action = "{{ url('mon-hoc') }}/" + id;
            document.getElementById('monHocMethod').value = 'PUT';
            document.getElementById('monHocId').value = id;
            document.getElementById('ten_mon').value = ten_mon;
            document.getElementById('ma_mon').value = ma_mon;
            document.getElementById('mo_ta').value = mo_ta;
            document.getElementById('monHocModalLabel').textContent = 'Sửa Môn học';
            
            // Reset error styles
            document.getElementById('monHocForm').classList.remove('was-validated');
            document.querySelectorAll('#monHocForm .form-control').forEach(el => {
                el.classList.remove('is-invalid');
            });
        }

        // Xác nhận xóa môn học
        function confirmDeleteMonHoc(id) {
            document.getElementById('deleteMonHocForm').action = "{{ url('mon-hoc') }}/" + id;
        }

        // Validate form trước khi submit
        document.getElementById('monHocForm')?.addEventListener('submit', function(e) {
            if (!this.checkValidity() === false) {
                e.preventDefault();
                e.stopPropagation();
            }
            this.classList.add('was-validated');
        }, false);

        // Auto-dismiss alerts
        document.querySelectorAll('.alert').forEach(function(alert) {
            setTimeout(function() {
                var bsAlert = new bootstrap.Alert(alert);
                // bsAlert.close();
            }, 5000);
        });

        // Smooth scroll to alerts
        document.querySelectorAll('.alert').forEach(function(alert) {
            alert.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        });

        // Add keyboard support - ESC to close modal
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                const modals = document.querySelectorAll('.modal.show');
                modals.forEach(modal => {
                    const bsModal = bootstrap.Modal.getInstance(modal);
                    if (bsModal) bsModal.hide();
                });
            }
        });

        // Form input enhancements
        document.querySelectorAll('#monHocForm .form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });
            
            input.addEventListener('blur', function() {
                if (!this.value) {
                    this.parentElement.classList.remove('focused');
                }
            });

            // Trigger validation on input
            input.addEventListener('input', function() {
                if (this.value) {
                    this.classList.remove('is-invalid');
                }
            });
        });
    </script>
    @endpush

</x-layout>