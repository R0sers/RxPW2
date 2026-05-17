<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Mobil') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="post" action="{{ route('cars.update', $car->id) }}" enctype="multipart/form-data" class="mt-6 space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="max-w-xl">
                        <x-input-label for="merk" value="Merek"/>
                        <x-text-input id="merk" type="text" name="merk" class="mt-1 block w-full" value="{{ old('merk', $car->merk) }}" required/>
                        <x-input-error class="mt-2" :messages="$errors->get('merk')" />
                    </div>

                    <div class="max-w-xl">
                        <x-input-label for="model" value="Model"/>
                        <x-text-input id="model" type="text" name="model" class="mt-1 block w-full" value="{{ old('model', $car->model) }}" required/>
                        <x-input-error class="mt-2" :messages="$errors->get('model')" />
                    </div>

                    <div class="max-w-xl">
                        <x-input-label for="year" value="Tahun"/>
                        <x-text-input id="year" type="number" name="year" class="mt-1 block w-full" value="{{ old('year', $car->year) }}" required/>
                        <x-input-error class="mt-2" :messages="$errors->get('year')" />
                    </div>

                    <div class="max-w-xl">
                        <x-input-label for="color" value="Warna"/>
                        <x-text-input id="color" type="text" name="color" class="mt-1 block w-full" value="{{ old('color', $car->color) }}" required/>
                        <x-input-error class="mt-2" :messages="$errors->get('color')" />
                    </div>

                    <div class="max-w-xl">
                        <x-input-label for="picture" value="Gambar"/>
                        <x-file-input id="picture" name="picture" class="mt-1 block w-full"/>
                        <x-input-error class="mt-2" :messages="$errors->get('picture')" />
                        @if($car->picture)
                            <img src="{{ asset('storage/pictures/'.$car->picture) }}" width="100px" class="mt-2" alt="Gambar"/>
                        @endif
                    </div>

                    <div class="flex items-center gap-4">
                        <x-secondary-button tag="a" href="{{ route('cars.index') }}">Cancel</x-secondary-button>
                        <x-primary-button name="save" value="true">Update</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>