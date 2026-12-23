<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Contact Edit') }}
                </h2>
            </div>
        </div>
    </x-slot>
    <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
        <div class="max-w">
            <form method="POST" action="{{ route('contacts.update', $contact->id) }}">
                @csrf
                @method('PUT')
                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" value="{{ $contact->name }}" />
                <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" value="{{ $contact->email }}" />
                <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" value="{{ $contact->phone }}" />
                <x-primary-button type="submit" class="mt-4">
                    {{ __('Save') }}
                </x-primary-button>
            </form>
        </div>
    </div>
</x-app-layout>
