<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Daftar Mobil') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6">
                <x-primary-button tag="a" href="{{ route('cars.create') }}">Tambah Data Mobil</x-primary-button>
                <x-primary-button tag="a" href="{{ route('cars.print') }}" target="_blank">Cetak Data Mobil</x-primary-button>
            </div>

            <x-table>
                <x-slot name="header">
                    <tr>
                        <th>#</th>
                        <th>Merek</th>
                        <th>Model</th>
                        <th>Tahun</th>
                        <th>Warna</th>
                        <th>Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </x-slot>

                @php $num=1; @endphp
                @foreach($cars as $car)
    <tr>
        <td>{{ $num++ }}</td>
        <td>{{ $car->merk }}</td>
        <td>{{ $car->model }}</td>
        <td>{{ $car->year }}</td>
        <td>{{ $car->color }}</td>
        <td class="text-center">
    @if($car->picture)
        <img src="{{ asset('storage/pictures/' . $car->picture) }}" width="100px" alt="Gambar"/>
    @else
        <span class="text-gray-400">No image</span>
    @endif
</td>
        <td>
            <x-primary-button tag="a" href="{{ route('cars.edit', $car->id) }}">Edit</x-primary-button>
            <form action="{{ route('cars.destroy', $car->id) }}" method="POST" style="display: inline;">
                @csrf
                @method('DELETE')
                <x-danger-button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus mobil ini?')">Hapus</x-danger-button>
            </form>
        </td>
    </tr>
@endforeach
            </x-table>
        </div>
    </div>
</x-app-layout>
