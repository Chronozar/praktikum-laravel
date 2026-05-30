<!DOCTYPE html>
<html>
<head>
    <title>Barang per Kategori</title>
</head>
<body>

    <h1>Kategori: {{ $kategori->nama_kategori }}</h1>

    @foreach($barangs as $barang)
    <p>
        {{ $barang->nama_barang }} -
        Stok: {{ $barang->stok }}
    </p>
    @endforeach

    <hr>

    @forelse($kategori->barangs as $barang)
        <p>
            Nama Barang: {{ $barang->nama_barang }} <br>
            Stok: {{ $barang->stok }}
        </p>

        <hr>
    @empty
        <p>Tidak ada barang pada kategori ini.</p>
    @endforelse

</body>
</html>