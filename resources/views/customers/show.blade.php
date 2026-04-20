<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Customer Details</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="mb-4">
                    <p class="text-xs text-gray-500 uppercase">Name</p>
                    <p>{{ $customer->name }}</p>
                </div>
                <div class="mb-4">
                    <p class="text-xs text-gray-500 uppercase">Gender</p>
                    <p class="text-blue-600">{{ ucfirst($customer->gender) }}</p>
                </div>
                <div class="mb-4">
                    <p class="text-xs text-gray-500 uppercase">Date of Birth</p>
                    <p>{{ $customer->date_of_birth }}</p>
                </div>
                <div class="mb-6">
                    <p class="text-xs text-gray-500 uppercase">Address</p>
                    <p>{{ $customer->address }}</p>
                </div>
                <div class="flex justify-end gap-2">
                    <a href="{{ route('customers.edit', $customer) }}"
                       class="bg-gray-800 text-white px-4 py-2 text-sm rounded">EDIT</a>
                    <a href="{{ route('customers.index') }}"
                       class="border px-4 py-2 text-sm rounded">BACK TO LIST</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>