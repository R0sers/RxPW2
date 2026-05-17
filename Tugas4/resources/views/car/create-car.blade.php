<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Tambah Mobil') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="post" action="{{ route('cars.store') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
                    @csrf

                    <div class="max-w-xl">
                        <x-input-label for="merk" value="Merek"/>
                        <x-text-input id="merk" type="text" name="merk" class="mt-1 block w-full" value="{{ old('merk') }}" required/>
                        <x-input-error class="mt-2" :messages="$errors->get('merk')" />
                    </div>

                    <div class="max-w-xl">
                        <x-input-label for="model" value="Model"/>
                        <x-text-input id="model" type="text" name="model" class="mt-1 block w-full" value="{{ old('model') }}" required/>
                        <x-input-error class="mt-2" :messages="$errors->get('model')" />
                    </div>

                    <div class="max-w-xl">
                        <x-input-label for="year" value="Tahun"/>
                        <x-text-input id="year" type="number" name="year" class="mt-1 block w-full" value="{{ old('year') }}" required/>
                        <x-input-error class="mt-2" :messages="$errors->get('year')" />
                    </div>

                    <div class="max-w-xl">
                        <x-input-label for="color" value="Warna"/>
                        <x-text-input id="color" type="text" name="color" class="mt-1 block w-full" value="{{ old('color') }}" required/>
                        <x-input-error class="mt-2" :messages="$errors->get('color')" />
                    </div>

                    <div class="max-w-xl">
                        <x-input-label for="picture" value="Gambar"/>
                        <x-file-input id="picture" name="picture" class="mt-1 block w-full"/>
                        <x-input-error class="mt-2" :messages="$errors->get('picture')" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-secondary-button tag="a" href="{{ route('cars.index') }}">Cancel</x-secondary-button>
                        <x-primary-button name="save" value="true">Save</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>