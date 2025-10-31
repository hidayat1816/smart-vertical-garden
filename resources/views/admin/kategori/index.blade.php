<x-admin>
    <div class="container-fluid py-4">
        <h2 class="fw-semibold mb-3 text-primary">Daftar Kategori</h2>

        <a href="{{ url('admin/kategori/create') }}" class="btn btn-primary mb-3">
            <i class="ti ti-plus"></i> Tambah Kategori
        </a>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-bordered align-middle text-center">
                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kategoris as $kategori)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $kategori['nama_kategori'] }}</td>
                                <td class="text-justify text-truncate"
                                    style="max-width: 100px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    {{ strip_tags(string: $kategori['deskripsi']) }}</td>
                                <td class="d-flex justify-contect-center gap-1">
                                    <a href="{{ url('admin/kategori/show', $kategori['id']) }}"
                                        class= "btn btn-sm btn-info"> <i class ="ti ti-eye"></i>
                                        <a href="{{ url('admin/artikel/edit', $kategori['id']) }}"
                                            class="btn btn-sm btn-warning"><i class="ti ti-edit"></i>
                                        </a>
                                        <form action="{{ url('admin/kategori/destroy', $kategori['id']) }}"
                                            method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger"
                                                onclick="return confirm('Yakin hapus kategori ini?')">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-admin>
