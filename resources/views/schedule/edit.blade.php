<x-layout bodyClass="g-sidenav-show bg-gray-200">

    <x-navbars.sidebar activePage="schedule"></x-navbars.sidebar>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-navbars.navs.auth titlePage="Chỉnh sửa lịch học"></x-navbars.navs.auth>

        <div class="container-fluid py-4">
            <div class="row">
                <div class="col-12">
                    <div class="card my-4">
                        <div class="card-body px-4 pt-4">
                            <h5 class="mb-4">Chỉnh sửa lịch học</h5>

                            @if ($errors->any())
                                <div class="alert alert-danger" role="alert">
                                    <h4 class="alert-heading">Lỗi xác thực!</h4>
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('schedule.update', $schedule) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="mb-3">
                                    <label for="class_id" class="form-label">Lớp học <span class="text-danger">*</span></label>
                                    <select class="form-select @error('class_id') is-invalid @enderror" id="class_id" name="class_id" required>
                                        <option value="">Chọn lớp học</option>
                                        @foreach ($classrooms as $classroom)
                                            <option value="{{ $classroom->id }}" {{ old('class_id', $schedule->class_id) == $classroom->id ? 'selected' : '' }}>
                                                {{ $classroom->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('class_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="schedule_date" class="form-label">Ngày bắt đầu <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="schedule_date" name="schedule_date" value="{{ $schedule->schedule_date->format('Y-m-d') }}" disabled>
                                    <small class="text-muted">Không thể chỉnh sửa ngày bắt đầu</small>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="start_time" class="form-label">Giờ bắt đầu <span class="text-danger">*</span></label>
                                            <input type="time" class="form-control @error('start_time') is-invalid @enderror" id="start_time" name="start_time" value="{{ $schedule->start_time }}" required>
                                            @error('start_time')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="end_time" class="form-label">Giờ kết thúc <span class="text-danger">*</span></label>
                                            <input type="time" class="form-control @error('end_time') is-invalid @enderror" id="end_time" name="end_time" value="{{ $schedule->end_time }}" required>
                                            @error('end_time')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="tuition_fee" class="form-label">Học phí (VNĐ)</label>
                                            <input type="number" step="0.01" class="form-control" id="tuition_fee" name="tuition_fee" value="{{ $schedule->tuition_fee }}" disabled>
                                            <small class="text-muted">Không thể chỉnh sửa học phí</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="num_sessions" class="form-label">Số buổi</label>
                                            <input type="number" class="form-control" id="num_sessions" name="num_sessions" value="{{ $schedule->num_sessions }}" disabled>
                                            <small class="text-muted">Không thể chỉnh sửa số buổi</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="room" class="form-label">Phòng</label>
                                    <input type="text" class="form-control @error('room') is-invalid @enderror" id="room" name="room" value="{{ old('room', $schedule->room) }}" maxlength="50">
                                    @error('room')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label for="notes" class="form-label">Ghi chú</label>
                                    <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3">{{ old('notes', $schedule->notes) }}</textarea>
                                    @error('notes')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Schedule Preview -->
                                @if ($schedule->num_sessions)
                                <div class="mb-4">
                                    <label class="form-label">Lịch học</label>
                                    <div class="alert alert-info">
                                        <table class="table table-sm mb-0">
                                            <thead>
                                                <tr>
                                                    <th>Buổi</th>
                                                    <th>Ngày</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @for ($i = 1; $i <= $schedule->num_sessions; $i++)
                                                    <tr>
                                                        <td>Buổi {{ $i }}</td>
                                                        <td>{{ $schedule->schedule_date->copy()->addDays(($i - 1) * 7)->format('d/m/Y') }}</td>
                                                    </tr>
                                                @endfor
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                @endif

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>Lưu thay đổi
                                    </button>
                                    <a href="{{ route('schedule') }}" class="btn btn-secondary">
                                        <i class="fas fa-times me-2"></i>Hủy
                                    </a>
                                    <button type="button" class="btn btn-danger ms-auto" onclick="deleteSchedule()">
                                        <i class="fas fa-trash me-2"></i>Xóa
                                    </button>
                                </div>
                            </form>

                            <script>
                                function deleteSchedule() {
                                    if (confirm('Bạn có chắc chắn muốn xóa lịch học này?')) {
                                        const form = document.createElement('form');
                                        form.method = 'POST';
                                        form.action = '{{ route('schedule.destroy', $schedule) }}';
                                        form.innerHTML = `
                                            {{ csrf_field() }}
                                            @method('DELETE')
                                        `;
                                        document.body.appendChild(form);
                                        form.submit();
                                    }
                                }
                            </script>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

</x-layout>
