<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Novi igrač</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('igraci.store') }}" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                @csrf
                <p class="text-sm text-gray-500">Status se upisuje kao evidentiran. U praćenje prelazi kad se otvori prvi nalog.</p>
                <div>
                    <x-input-label for="ime" value="Ime" />
                    <x-text-input id="ime" name="ime" class="mt-1 block w-full" :value="old('ime')" required />
                    <x-input-error :messages="$errors->get('ime')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="prezime" value="Prezime" />
                    <x-text-input id="prezime" name="prezime" class="mt-1 block w-full" :value="old('prezime')" required />
                    <x-input-error :messages="$errors->get('prezime')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="pozicija" value="Pozicija" />
                    <select id="pozicija" name="pozicija" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        @foreach (\App\Models\Igrac::POZICIJE as $pozicija)
                            <option value="{{ $pozicija }}" @selected(old('pozicija') === $pozicija)>{{ $pozicija }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="datum_rodjenja" value="Datum rođenja" />
                    <x-text-input id="datum_rodjenja" name="datum_rodjenja" type="date" class="mt-1 block w-full" :value="old('datum_rodjenja')" required />
                    <x-input-error :messages="$errors->get('datum_rodjenja')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="klub_id" value="Klub" />
                    <select id="klub_id" name="klub_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        @foreach ($klubovi as $klub)
                            <option value="{{ $klub->id }}" @selected(old('klub_id') == $klub->id)>{{ $klub->naziv }}, {{ $klub->grad }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('klub_id')" class="mt-1" />
                </div>
                <x-primary-button>Sačuvaj</x-primary-button>
            </form>
        </div>
    </div>
</x-app-layout>
