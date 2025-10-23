<x-app-layout>
    <div class="card shadow-sm mx-auto p-4" style="max-width: 800px;">
        <h4 class="mb-4 text-center fw-bold">👤 Edit Profil</h4>

        <!-- Pesan sukses -->
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
          @csrf
          @method('PATCH') 

            <div class="row mb-3">
                <div class="col-md-4 text-center">
                    @php
                        $user = Auth::user();
                        $fotoPath = $user->foto ? asset('storage/' . $user->foto) : asset('images/default-profile.png');
                    @endphp
                    <img src="{{ $fotoPath }}" alt="Foto Profil"
                        class="rounded-circle mb-3 shadow"
                        style="width: 150px; height: 150px; object-fit: cover;">
                    <div class="mb-3">
                        <label for="foto" class="form-label">Ganti Foto Profil</label>
                        <input type="file" name="foto" id="foto" class="form-control" accept="image/*">
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="name" class="form-label">Username</label>
                        <input type="text" class="form-control" name="name" value="{{ old('name', $user->name) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" name="nama_lengkap" value="{{ old('nama_lengkap', $user->nama_lengkap) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="nim" class="form-label">NIM</label>
                        <input type="text" class="form-control" name="nim" value="{{ old('nim', $user->nim) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" value="{{ old('email', $user->email) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                        <input type="text" class="form-control" name="tempat_lahir" value="{{ old('tempat_lahir', $user->tempat_lahir) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                        <input type="date" class="form-control" name="tanggal_lahir" value="{{ old('tanggal_lahir', $user->tanggal_lahir) }}" required>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary">⬅️ Kembali</a>
                        <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
