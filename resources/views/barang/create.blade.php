@extends('layouts.main')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-8">

        <div class="card shadow border-0">

            <!-- Header -->
            <div class="card-header bg-primary text-white">

                <h4 class="mb-0">
                    Tambah Barang
                </h4>

            </div>

            <!-- Body -->
            <div class="card-body">

                <form action="{{ route('barang.store') }}"
                      method="POST">

                    @csrf

                    <!-- Nama Barang -->
                    <div class="mb-3">

                        <label for="nama_barang"
                               class="form-label fw-semibold">

                               Nama Barang

                        </label>

                        <input type="text"
                               class="form-control"
                               id="nama_barang"
                               name="nama_barang"
                               value="{{ old('nama_barang') }}"
                               placeholder="Masukkan nama barang">

                    </div>

                    <!-- Kategori -->
                    <div class="mb-3">

                        <label for="kategori_id"
                               class="form-label fw-semibold">

                               Kategori

                        </label>

                        <select class="form-select"
                                id="kategori_id"
                                name="kategori_id">

                            <option value="">
                                -- Pilih Kategori --
                            </option>

                            @foreach($kategori as $k)

                                <option value="{{ $k->id }}">

                                    {{ $k->nama_kategori }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <!-- Harga -->
                    <div class="mb-3">

                        <label for="harga"
                               class="form-label fw-semibold">

                               Harga

                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                Rp
                            </span>

                            <input type="number"
                                   class="form-control"
                                   id="harga"
                                   name="harga"
                                   value="{{ old('harga') }}"
                                   placeholder="Masukkan harga">

                        </div>

                    </div>

                    <!-- Stok -->
                    <div class="mb-4">

                        <label for="stok"
                               class="form-label fw-semibold">

                               Stok

                        </label>

                        <input type="number"
                               class="form-control"
                               id="stok"
                               name="stok"
                               value="{{ old('stok') }}"
                               placeholder="Masukkan jumlah stok">

                    </div>

                    <!-- Tombol -->
                    <div class="d-flex gap-2">

                        <button type="submit"
                                class="btn btn-primary">

                                Simpan

                        </button>

                        <a href="{{ route('barang.index') }}"
                           class="btn btn-secondary">

                           Kembali

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection