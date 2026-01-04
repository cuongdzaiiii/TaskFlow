@extends('layouts.app')

@section('content')
<div >
    <div class="flex items-start justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Tạo người dùng</h1>
            <p class="text-sm text-gray-500 mt-1">Nhập thông tin cơ bản, phòng ban và vai trò cho nhân viên.</p>
        </div>

        <a href="{{ route('user.index') }}"
           class="inline-flex items-center rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
            Quay lại
        </a>
    </div>

    {{-- Tổng lỗi --}}
    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-700">
            <div class="font-semibold mb-1">Có lỗi xảy ra</div>
            <ul class="list-disc pl-5 text-sm space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('user.create.post') }}" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Cột trái: Thông tin cơ bản --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="rounded-2xl bg-white shadow-sm border border-gray-100">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <h2 class="text-lg font-semibold text-gray-900">Thông tin cơ bản</h2>
                        <p class="text-sm text-gray-500 mt-1">Các trường có dấu * là bắt buộc.</p>
                    </div>

                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Mã nhân viên *</label>
                            <input name="employee_code" value="{{ old('employee_code') }}"
                                   class="w-full rounded-xl border px-3 py-2.5 text-sm focus:outline-none focus:ring"
                                   placeholder="VD: EMP001">
                            @error('employee_code') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Họ tên *</label>
                            <input name="name" value="{{ old('name') }}"
                                   class="w-full rounded-xl border px-3 py-2.5 text-sm focus:outline-none focus:ring"
                                   placeholder="VD: Nguyễn Văn A">
                            @error('name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                   class="w-full rounded-xl border px-3 py-2.5 text-sm focus:outline-none focus:ring"
                                   placeholder="VD: a@email.com">
                            @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Số điện thoại</label>
                            <input name="phone" value="{{ old('phone') }}"
                                   class="w-full rounded-xl border px-3 py-2.5 text-sm focus:outline-none focus:ring"
                                   placeholder="VD: 09xxxxxxxx">
                            @error('phone') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Giới tính</label>
                            <select name="gender"
                                    class="w-full rounded-xl border px-3 py-2.5 text-sm focus:outline-none focus:ring">
                                <option value="">-- Chọn --</option>
                                <option value="1" @selected(old('gender')==='1')>Nam</option>
                                <option value="0" @selected(old('gender')==='0')>Nữ</option>
                                <option value="2" @selected(old('gender')==='2')>Khác</option>
                            </select>
                            @error('gender') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Ngày sinh</label>
                            <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}"
                                   class="w-full rounded-xl border px-3 py-2.5 text-sm focus:outline-none focus:ring">
                            @error('date_of_birth') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Địa chỉ</label>
                            <input name="address" value="{{ old('address') }}"
                                   class="w-full rounded-xl border px-3 py-2.5 text-sm focus:outline-none focus:ring"
                                   placeholder="Số nhà, đường, quận/huyện, tỉnh/thành">
                            @error('address') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                {{-- Mật khẩu --}}
                <div class="rounded-2xl bg-white shadow-sm border border-gray-100">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <h2 class="text-lg font-semibold text-gray-900">Bảo mật</h2>
                        <p class="text-sm text-gray-500 mt-1">Nếu bỏ trống, mật khẩu mặc định là <span class="font-semibold">123456</span>.</p>
                    </div>

                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Mật khẩu</label>
                            <input type="password" name="password"
                                   class="w-full rounded-xl border px-3 py-2.5 text-sm focus:outline-none focus:ring"
                                   placeholder="Nhập mật khẩu">
                            @error('password') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nhập lại mật khẩu</label>
                            <input type="password" name="password_confirmation"
                                   class="w-full rounded-xl border px-3 py-2.5 text-sm focus:outline-none focus:ring"
                                   placeholder="Nhập lại">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Cột phải: Tổ chức + avatar + trạng thái --}}
            <div class="space-y-6">
                <div class="rounded-2xl bg-white shadow-sm border border-gray-100">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <h2 class="text-lg font-semibold text-gray-900">Tổ chức</h2>
                        <p class="text-sm text-gray-500 mt-1">Phân quyền và phòng ban.</p>
                    </div>

                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Phòng ban</label>
                            <select name="department_id"
                                    class="w-full rounded-xl border px-3 py-2.5 text-sm focus:outline-none focus:ring">
                                <option value="">-- Chọn --</option>
                                @foreach($departments as $d)
                                    <option value="{{ $d->id }}" @selected(old('department_id')==$d->id)>{{ $d->name }}</option>
                                @endforeach
                            </select>
                            @error('department_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Vai trò</label>
                            <select name="role_id"
                                    class="w-full rounded-xl border px-3 py-2.5 text-sm focus:outline-none focus:ring">
                                <option value="">-- Chọn --</option>
                                @foreach($roles as $r)
                                    <option value="{{ $r->id }}" @selected(old('role_id')==$r->id)>{{ $r->name }}</option>
                                @endforeach
                            </select>
                            @error('role_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Bằng cấp</label>
                            <input name="degree" value="{{ old('degree') }}"
                                   class="w-full rounded-xl border px-3 py-2.5 text-sm focus:outline-none focus:ring"
                                   placeholder="VD: Cử nhân / Kỹ sư...">
                            @error('degree') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl bg-white shadow-sm border border-gray-100">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <h2 class="text-lg font-semibold text-gray-900">Hồ sơ</h2>
                        <p class="text-sm text-gray-500 mt-1">Avatar và trạng thái tài khoản.</p>
                    </div>

                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Avatar URL</label>
                            <input name="avatar_url" value="{{ old('avatar_url') }}"
                                   class="w-full rounded-xl border px-3 py-2.5 text-sm focus:outline-none focus:ring"
                                   placeholder="https://...">
                            @error('avatar_url') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Trạng thái *</label>
                            <select name="status"
                                    class="w-full rounded-xl border px-3 py-2.5 text-sm focus:outline-none focus:ring">
                                <option value="1" @selected(old('status','1')=='1')>Hoạt động</option>
                                <option value="0" @selected(old('status')=='0')>Khóa</option>
                            </select>
                            @error('status') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="pt-2 flex gap-2">
                            <button class="w-full rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                                Lưu
                            </button>
                            <a href="{{ route('user.index') }}"
                               class="w-full text-center rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                                Hủy
                            </a>
                        </div>

                        <p class="text-xs text-gray-500">* Bắt buộc</p>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
