<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Customer</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Edit Customer</h3>

                <form method="POST" action="{{ route('customers.update', $customer) }}">
                    @csrf @method('PUT')

                    <div class="mb-4">
                        <label class="block text-sm mb-1">Name</label>
                        <input type="text" name="name" value="{{ old('name', $customer->name) }}"
                               class="w-full border rounded px-3 py-2 text-sm">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm mb-1">Address</label>
                        <textarea name="address" rows="3"
                                  class="w-full border rounded px-3 py-2 text-sm">{{ old('address', $customer->address) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm mb-1">Gender</label>
                        <select name="gender" class="w-full border rounded px-3 py-2 text-sm">
                            <option value="male"   {{ $customer->gender == 'male'   ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ $customer->gender == 'female' ? 'selected' : '' }}>Female</option>
                        </select>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm mb-1">Date of Birth</label>
                        <input type="date" name="date_of_birth"
                               value="{{ old('date_of_birth', $customer->date_of_birth) }}"
                               class="w-full border rounded px-3 py-2 text-sm">
                    </div>

                    <div class="flex justify-end gap-2">
                        <a href="{{ route('customers.index') }}"
                           class="text-sm px-4 py-2">Cancel</a>
                        <button type="submit"
                                class="bg-gray-800 text-white px-4 py-2 text-sm rounded">UPDATE CUSTOMER</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>