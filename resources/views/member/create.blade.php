<x-app-layout>
    <div class="max-w-lg mx-auto mt-10 bg-white p-6 rounded shadow">
        <h2 class="text-xl font-bold mb-4">Form Daftar Anggota</h2>

        <form method="POST" action="{{ route('member.store') }}">
            @csrf

            <div class="mb-4">
                <label class="block font-medium">NIS</label>
                <input type="text" name="nis"
                    value="{{ auth()->user()->username }}"
                    class="w-full border rounded px-3 py-2"
                    readonly>
            </div>

            <div class="mb-4">
                <label class="block font-medium">No Telepon</label>
                <input type="text" name="no_telp"
                    class="w-full border rounded px-3 py-2"
                    required>
            </div>

            <div class="mb-4">
                <label class="block font-medium">Alamat</label>
                <textarea name="alamat"
                    class="w-full border rounded px-3 py-2"
                    required></textarea>
            </div>

            <button type="submit"
                class="bg-blue-500 text-white px-4 py-2 rounded">
                Simpan
            </button>
        </form>
    </div>
</x-app-layout>