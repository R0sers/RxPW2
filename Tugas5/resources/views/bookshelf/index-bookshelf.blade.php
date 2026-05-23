<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Daftar Rak Buku') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6">
                <x-primary-button tag="a" href="{{ route('bookshelves.create') }}">Tambah </x-primary-button>
                <x-primary-button tag="a" href="{{ route('bookshelves.print') }}" target="_blank">Print </x-primary-button>
                <x-primary-button tag="a" href="{{ route('bookshelves.export') }}" target="_blank">Eksport </x-primary-button>
                <x-primary-button
                    x-data=""
                    x-on:click.prevent="$dispatch('open-modal', 'import-book')">Import </x-primary-button>
            </div>
            <x-modal name="import-book" focusable maxWidth="xl">
                <form method="post" action="{{ route('bookshelves.import') }}"
                    class="p-6" enctype="multipart/form-data">
                    @csrf

                    <h2 class="text-lg font-medium text-gray-900 dark:text-gray-
                        100">

                        {{ __('Import Data Rak Buku') }}
                    </h2>
                    <div class="max-w-xl">
                        <x-input-label for="cover" class="sr-only" value="File
                                Import" />

                        <x-file-input id="cover" name="file" class="mt-1 block w-
                                full" required />

                    </div>
                    <div class="mt-6 flex justify-end">
                        <x-secondary-button x-on:click="$dispatch('close')">
                            {{ __('Cancel') }}
                        </x-secondary-button>
                        <x-primary-button class="ml-3">
                            {{ __('Upload') }}
                        </x-primary-button>
                    </div>
                </form>
            </x-modal>


            <x-table>
                <x-slot name="header">
                    <tr>
                        <th>#</th>
                        <th>Code Rak</th>
                        <th>Nama Rak</th>
                        <th>Aksi</th>
                    </tr>
                </x-slot>

                @php $num=1; @endphp
                @foreach($bookshelfs as $bookshelf)
                <tr>
                    <td>{{ $num++ }}</td>
                    <td>{{ $bookshelf->code }}</td>
                    <td>{{ $bookshelf->name }}</td>
                    <td>
                        <x-primary-button tag="a" href="{{ route('bookshelves.edit', $bookshelf->id) }}">Edit</x-primary-button>
                        <form action="{{ route('bookshelves.destroy', $bookshelf->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <x-danger-button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus rak buku ini?')">Hapus</x-danger-button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </x-table>
        </div>
    </div>
</x-app-layout>