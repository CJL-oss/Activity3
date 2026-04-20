<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Customers</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold">Customer List</h3>
                    <a href="{{ route('customers.create') }}"
                       class="bg-gray-800 text-white px-4 py-2 rounded text-sm">ADD CUSTOMER</a>
                </div>

                @if(session('success'))
                    <div class="mb-4 text-green-600">{{ session('success') }}</div>
                @endif

                <table class="w-full text-sm text-left">
                    <thead class="uppercase text-xs text-gray-500">
                        <tr>
                            <th class="py-2">Name</th>
                            <th>Gender</th>
                            <th>Date of Birth</th>
                            <th>Address</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($customers as $customer)
                        <tr class="border-t">
                            <td class="py-2">{{ $customer->name }}</td>
                            <td>{{ $customer->gender }}</td>
                            <td>{{ $customer->date_of_birth }}</td>
                            <td>{{ $customer->address }}</td>
                            <td class="flex gap-1 py-2">
                                <a href="{{ route('customers.show', $customer) }}"
                                   class="border px-2 py-1 text-xs rounded">VIEW</a>
                                <a href="{{ route('customers.edit', $customer) }}"
                                   class="bg-blue-600 text-white px-2 py-1 text-xs rounded">EDIT</a>
                                <form action="{{ route('customers.destroy', $customer) }}" method="POST"
                                      onsubmit="return confirm('Delete this customer?')">
                                    @csrf @method('DELETE')
                                    <button class="bg-red-600 text-white px-2 py-1 text-xs rounded">DELETE</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>