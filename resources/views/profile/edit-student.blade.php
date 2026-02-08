<x-layout bodyClass="g-sidenav-show bg-gray-200">
    <x-navbars.sidebar activePage="profile"></x-navbars.sidebar>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <x-navbars.navs.auth titlePage="Chỉnh sửa hồ sơ"></x-navbars.navs.auth>

        <div class="container-fluid py-4">
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-lg border-0">
                        <div class="card-header bg-gradient-primary pb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 text-white font-weight-bold">
                                    <i class="material-icons align-middle me-2" style="font-size: 24px;">edit</i>
                                    Chỉnh sửa thông tin cá nhân
                                </h5>
                                <a href="{{ route('profile') }}" class="btn btn-sm btn-light">
                                    <i class="material-icons align-middle me-1" style="font-size: 18px;">arrow_back</i>
                                    Quay lại
                                </a>
                            </div>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('profile.update') }}" method="PUT" id="profileForm">
                                @csrf
                                @method('PUT')

                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label">Tên đầy đủ <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                            name="name" value="{{ old('name', $user->name ?? $student->full_name) }}" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Email <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                            name="email" value="{{ old('email', $user->email) }}" required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label">Số điện thoại</label>
                                        <input type="text" class="form-control @error('sdt') is-invalid @enderror" 
                                            name="sdt" value="{{ old('sdt', $user->sdt) }}">
                                        @error('sdt')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Ngày sinh</label>
                                        <input type="date" class="form-control @error('ngay_sinh') is-invalid @enderror" 
                                            name="ngay_sinh" value="{{ old('ngay_sinh', $user->ngay_sinh) }}">
                                        @error('ngay_sinh')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-4">
                                    <div class="col-12">
                                        <label class="form-label">Địa chỉ</label>
                                        <textarea class="form-control @error('dia_chi') is-invalid @enderror" 
                                            name="dia_chi" rows="2">{{ old('dia_chi', $user->dia_chi ?? $student->address) }}</textarea>
                                        @error('dia_chi')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <hr>

                                <h6 class="text-muted text-uppercase text-xs font-weight-bolder mb-3">Thông tin phụ huynh</h6>

                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label">Tên phụ huynh</label>
                                        <input type="text" class="form-control @error('parent_name') is-invalid @enderror" 
                                            name="parent_name" value="{{ old('parent_name', $student->parent_name) }}">
                                        @error('parent_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Số điện thoại phụ huynh</label>
                                        <input type="text" class="form-control @error('parent_phone') is-invalid @enderror" 
                                            name="parent_phone" value="{{ old('parent_phone', $student->parent_phone) }}">
                                        @error('parent_phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="material-icons align-middle me-1" style="font-size: 18px;">save</i>
                                        Lưu thay đổi
                                    </button>
                                    <a href="{{ route('profile') }}" class="btn btn-secondary">
                                        <i class="material-icons align-middle me-1" style="font-size: 18px;">cancel</i>
                                        Hủy
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</x-layout>
