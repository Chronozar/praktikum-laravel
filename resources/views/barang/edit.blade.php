@extends('layouts.admin')

@section('content')

<h2>Edit Barang</h2>

<form action="{{ route('barang.update', $barang->id) }}"
      method="POST">

    @csrf
    @method('PUT')

    <!-- Kategori -->
    <div class="mb-3">

        <label class="form-label">
            Kategori
        </label>

        <select name="kategori_id"
                class="form-control">

            @foreach($kategori as $k)

                <option value="{{ $k->id }}"
                    {{ $barang->kategori_id == $k->id ? 'selected' : '' }}>

                    {{ $k->nama_kategori }}

                </option>

            @endforeach

        </select>

    </div>

    <!-- Nama Barang -->
    <div class="mb-3">

        <label class="form-label">
            Nama Barang
        </label>

        <input type="text"
               name="nama_barang"
               class="form-control"
               value="{{ old('nama_barang', $barang->nama_barang) }}">

    </div>

    <!-- Harga -->
    <div class="mb-3">

        <label class="form-label">
            Harga
        </label>

        <input type="number"
               name="harga"
               class="form-control"
               value="{{ old('harga', $barang->harga) }}">

    </div>

    <!-- Stok -->
    <div class="mb-3">

        <label class="form-label">
            Stok
        </label>

        <input type="number"
               name="stok"
               class="form-control"
               value="{{ old('stok', $barang->stok) }}">

    </div>

    <!-- Tombol -->
    <button type="submit"
            class="btn btn-primary">

            Update

    </button>

    <a href="{{ route('barang.index') }}"
       class="btn btn-secondary">

       Kembali

    </a>

</form>

@endsection