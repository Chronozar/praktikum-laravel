<form action="{{route('barang.destroy', $barang->id)}}" method="POST">
    @csrf
    @method('DELETE')
    <p>Apakah Anda yakin ingin menghapus barang <strong>{{ $barang->nama_barang }}</strong>?</p>
    <button type="submit" class="btn btn-danger">Hapus</button>
    <a href="{{ route('barang.index') }}" class="btn btn-secondary">Batal</a>