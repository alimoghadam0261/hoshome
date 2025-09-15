<div dir="rtl">
    <div class="container mx-auto p-6 space-y-6">
        <!-- فرم ثبت کاربر -->
        <div class="bg-white p-4 rounded shadow">
            <h2 class="text-xl font-bold mb-4">ثبت کاربر جدید</h2>
            <form wire:submit.prevent="save" class="space-y-4">
                <div>
                    <label>نام</label>
                    <input type="text" wire:model="name" class="border p-2 w-full">
                    @error('name') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label>ایمیل</label>
                    <input type="email" wire:model="email" class="border p-2 w-full">
                    @error('email') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label>کد پرسنلی</label>
                    <input type="text" wire:model="staff_code" class="border p-2 w-full">
                    @error('staff_code') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label>رمز عبور</label>
                    <input type="password" wire:model="password" class="border p-2 w-full">
                    @error('password') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label>نقش</label>
                    <select wire:model="role_id" class="border p-2 w-full">
                        <option value="">انتخاب نقش</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                        @endforeach
                    </select>
                    @error('role_id') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>
                <div>
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">ثبت</button>
                </div>
            </form>
        </div>

        <!-- لیست کاربران ثبت شده -->
        <div class="bg-gray-50 p-4 rounded shadow">
            <h2 class="text-xl font-bold mb-4">لیست کاربران</h2>
            <table class="w-full border-collapse border">
                <thead>
                <tr class="bg-gray-200">
                    <th class="border px-2 py-1">نام</th>
                    <th class="border px-2 py-1">ایمیل</th>
                    <th class="border px-2 py-1">کد پرسنلی</th>
                    <th class="border px-2 py-1">نقش</th>
                </tr>
                </thead>
                <tbody>
                @foreach($employees as $emp)
                    <tr>
                        <td class="border px-2 py-1">{{ $emp->name }}</td>
                        <td class="border px-2 py-1">{{ $emp->email }}</td>
                        <td class="border px-2 py-1">{{ $emp->staff_code }}</td>
                        <td class="border px-2 py-1">{{ $emp->role->name ?? '-' }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
