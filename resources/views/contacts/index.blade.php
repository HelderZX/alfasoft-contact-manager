<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Contacts') }}
                </h2>
            </div>
        <div class="flex items-center">
            <x-primary-button class="ml-4">
                <a href="{{ route('contacts.create') }}" class="text-white hover:underline">Create New Contact</a>
            </x-primary-button>
        </div>
    </x-slot>
    <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
        <table id="contacts-table" class="min-w-full border-collapse border border-gray-300">
            <thead>
                <tr>
                    <th class="border border-gray-300 px-4 py-2">Name</th>
                    <th class="border border-gray-300 px-4 py-2">Email</th>
                    <th class="border border-gray-300 px-4 py-2">Phone</th>
                    <th class="border border-gray-300 px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($contacts as $contact)
                <tr>
                    <td class="border border-gray-300 px-4 py-2">{{ $contact->name }}</td>
                    <td class="border border-gray-300 px-4 py-2">{{ $contact->email }}</td>
                    <td class="border border-gray-300 px-4 py-2">{{ $contact->phone }}</td>
                    <td class="border border-gray-300 px-4 py-2 flex space-x-2">
                        <x-primary-button class="ml-4">
                            <a href="{{ route('contacts.show', $contact->id) }}" class="text-white hover:underline">View</a>
                        </x-primary-button>
                        <x-primary-button class="ml-4">
                            <a href="{{ route('contacts.edit', $contact->id) }}" class="text-white hover:underline">Edit</a>
                        </x-primary-button>
                        <form action="{{ route('contacts.destroy', $contact->id) }}" method="POST" class="inline-block ml-2">
                            @csrf
                            @method('DELETE')
                            <x-primary-button type="submit" class="ml-4">
                                <span class="text-white hover:underline">Delete</span>
                            </x-primary-button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
</x-app-layout>
