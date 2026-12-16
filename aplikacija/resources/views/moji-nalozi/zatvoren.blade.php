<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Nalog</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p class="text-gray-800">{{ $poruka }}</p>
                <a href="{{ route('moji-nalozi.index') }}" class="mt-4 inline-block text-sm text-indigo-600">Nazad na naloge</a>
            </div>
        </div>
    </div>
</x-app-layout>
