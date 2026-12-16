<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Izmena igrača</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('igraci.update', $igrac) }}" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                @csrf
                @method('PUT')
                <p class="text-sm text-gray-500">Status se ovde ne menja. To ide odlukom, ili otvaranjem i otkazivanjem naloga.</p>
                <div>
                    <x-input-label for="ime" value="Ime" />
                    <x-text-input id="ime" name="ime" class="mt-1 block w-full" :value="old('ime', $igrac->ime)" required />
                </div>
                <div>
                    <x-input-label for="prezime" value="Prezime" />
                    <x-text-input id="prezime" name="prezime" class="mt-1 block w-full" :value="old('prezime', $igrac->prezime)" required />
                </div>
                <div>
                    <x-input-label for="pozicija" value="Pozicija" />
                    <select id="pozicija" name="pozicija" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        @foreach (\App\Models\Igrac::POZICIJE as $pozicija)
                            <option value="{{ $pozicija }}" @selected(old('pozicija', $igrac->pozicija) === $pozicija)>{{ $pozicija }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="datum_rodjenja" value="Datum rođenja" />
                    <x-text-input id="datum_rodjenja" name="datum_rodjenja" type="date" class="mt-1 block w-full" :value="old('datum_rodjenja', $igrac->datum_rodjenja->format('Y-m-d'))" required />
                </div>
                <div>
                    <x-input-label for="klub_id" value="Klub" />
                    <select id="klub_id" name="klub_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        @foreach ($klubovi as $klub)
                            <option value="{{ $klub->id }}" @selected(old('klub_id', $igrac->klub_id) == $klub->id)>{{ $klub->naziv }}</option>
                        @endforeach
                    </select>
                </div>
                <x-primary-button>Sačuvaj</x-primary-button>
            </form>
        </div>
    </div>
</x-app-layout>
