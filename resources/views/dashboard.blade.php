<x-app-layout>
    <div class="card shadow-sm p-4">
        <h4 class="mb-3">Selamat Datang, {{ Auth::user()->name }} 👋</h4>
        <p><strong>Nama Lengkap:</strong> {{ Auth::user()->nama_lengkap }}</p>
        <p><strong>NIM:</strong> {{ Auth::user()->nim }}</p>
        <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
        <p><strong>Tempat, Tanggal Lahir:</strong>
            {{ Auth::user()->tempat_lahir }}, {{ \Carbon\Carbon::parse(Auth::user()->tanggal_lahir)->format('d M Y') }}
        </p>

        <div class="mt-4">
            <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary me-2">✏️ Edit Profil</a>
            <a href="{{ route('home') }}" class="btn btn-success">Kembali ke Home</a>
        </div>
    </div>
</x-app-layout>
