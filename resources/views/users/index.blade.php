@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold">Danh sách User</h1>

        <a href="{{ route('user.create') }}"
           class="inline-flex items-center rounded-lg border px-4 py-2 text-sm hover:bg-gray-100">
            + Tạo người dùng
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-lg bg-green-100 px-4 py-3 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full border border-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 border-b">ID</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 border-b">Người dùng</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 border-b">Email</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 border-b">Phòng ban</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 border-b">Chức vụ</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 border-b">Trạng thái</th>
                    <th class="px-4 py-3 text-center text-sm font-semibold text-gray-600 border-b w-48">
                        Hành động
                    </th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
                @foreach($users as $user)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-sm text-gray-700">
                        {{ $user->id }}
                    </td>

                    {{-- Avatar + Name --}}
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            @if($user->avatar_url)
                                <img src="{{ $user->avatar_url }}"
                                    alt="avatar"
                                    class="h-9 w-9 rounded-full object-cover border">
                            @else
                                <div class="h-9 w-9 rounded-full bg-gray-200 flex items-center justify-center text-xs font-semibold text-gray-600">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                            @endif

                            <div class="leading-tight">
                                <div class="text-sm font-medium text-gray-800">
                                    {{ $user->name }}
                                </div>
                                @if($user->phone)
                                    <div class="text-xs text-gray-500">
                                        {{ $user->phone }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </td>


                    <td class="px-4 py-3 text-sm text-gray-700">
                        {{ $user->email }}
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-700">
                        {{ $user->department->name ?? '' }}
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-700">
                        {{ $user->role->name ?? '' }}
                    </td>
                    <td class="px-4 py-3 text-sm">
                        @if($user->status == 1)
                            <span class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                Hoạt động
                            </span>
                        @else
                            <span class="inline-flex items-center rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700">
                                Khóa
                            </span>
                        @endif
                    </td>

                    <td class="px-4 py-3 text-center">
                        <a href="{{ route('user.edit', $user->id) }}"
                           class="inline-flex items-center rounded-md bg-yellow-500 px-3 py-1.5 text-sm font-medium text-white hover:bg-yellow-600">
                            Sửa
                        </a>

                        <form action="{{ route('user.delete', $user->id) }}"
                              method="POST"
                              class="inline-block ml-2">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Xóa user này?')"
                                    class="inline-flex items-center rounded-md bg-red-500 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-600">
                                Xóa
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $users->links() }}
    </div>
</div>
@endsection
