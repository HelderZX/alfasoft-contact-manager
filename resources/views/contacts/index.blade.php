<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Contacts') }}
        </h2>
    </x-slot>
    <div class="flex justify-between items-center">
        <table id="contacts-table" class="table-auto border-collapse border border-gray-300">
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
                    <td class="border border-gray-300 px-4 py-2">
                        <x-primary-button class="ml-4">
                            <a href="{{ route('contacts.show', $contact->id) }}" class="text-white hover:underline">View</a>
                        </x-primary-button>
                        <x-primary-button class="ml-4">
                            <a href="{{ route('contacts.edit', $contact->id) }}" class="text-white hover:underline">Edit</a>
                        </x-primary-button>
                        <form action="{{ route('contacts.destroy', $contact->id) }}" method="POST    " class="inline-block ml-2">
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
