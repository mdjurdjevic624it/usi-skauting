<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Novi klub</h2>
    </x-slot>
    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('klubovi.store') }}" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                @csrf
                <div>
                    <x-input-label for="naziv" value="Naziv" />
                    <x-text-input id="naziv" name="naziv" class="mt-1 block w-full" :value="old('naziv')" required />
                    <x-input-error :messages="$errors->get('naziv')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="grad" value="Grad" />
                    <x-text-input id="grad" name="grad" class="mt-1 block w-full" :value="old('grad')" required />
                </div>
                <div>
                    <x-input-label for="drzava" value="Država" />
                    <x-text-input id="drzava" name="drzava" class="mt-1 block w-full" :value="old('drzava', 'Srbija')" required />
                </div>
                <x-primary-button>Sačuvaj</x-primary-button>
            </form>
        </div>
    </div>
</x-app-layout>
