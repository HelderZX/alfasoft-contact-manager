<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Contact Details') }}
                </h2>
            </div>
            <div class="flex items-center">
                <x-primary-button class="ml-4">
                    <a href="{{ route('contacts.edit', $contact->id) }}" class="text-white hover:underline">Edit</a>
                </x-primary-button>
                <form action="{{ route('contacts.destroy', $contact->id) }}" method="POST" class="inline-block ml-2">
                    @csrf
                    @method('DELETE')
                    <x-danger-button type="submit" class="ml-4">
                        <span class="text-white hover:underline">Delete</span>
                    </x-danger-button>
                </form>
            </div>
        </div>
    </x-slot>
    <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
        <div class="max-w">
            <x-input-label>
                {{ __('Name') }}
            </x-input-label>
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" value="{{ $contact->name }}" disabled />
            <x-input-label class="mt-4">
                {{ __('Email') }}
            </x-input-label>
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" value="{{ $contact->email }}" disabled />
            <x-input-label class="mt-4">
                {{ __('Phone') }}
            </x-input-label>
            <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" value="{{ $contact->phone }}" disabled />
        </div>
    </div>
</x-app-layout>
