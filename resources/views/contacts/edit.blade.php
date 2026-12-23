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
                <div class="mb-4">
                    <x-input-label>{{ __('Name') }}</x-input-label>
                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $contact->name)" />
                    <x-input-error :messages="$errors->get('name')">
                        @error('name')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </x-input-error>
                </div>
                <div class="mb-4"></div>
                    <x-input-label class="mt-4">{{ __('Email') }}</x-input-label>
                    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $contact->email)" />
                    <x-input-error :messages="$errors->get('email')">
                        @error('email')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </x-input-error>
                </div>
                <div class="mb-4">
                    <x-input-label class="mt-4">{{ __('Phone') }}</x-input-label>
                    <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $contact->phone)" />
                    <x-input-error :messages="$errors->get('phone')">
                        @error('phone')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </x-input-error>
                </div>
                <x-primary-button type="submit" class="mt-4">
                    {{ __('Save') }}
                </x-primary-button>
            </form>
        </div>
    </div>
</x-app-layout>
