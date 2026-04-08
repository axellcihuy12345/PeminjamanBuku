<x-app-layout>
    <div class="max-w-xl mx-auto mt-10">
        
        <h2 class="text-2xl font-bold text-center mb-6">
            REGISTER MEMBER
        </h2>

        <div class="bg-white p-6 rounded-xl shadow">

            <h3 class="font-semibold mb-3">IDENTITAS SISWA</h3>

            <!-- Nama -->
            <p class="text-red-500 text-sm">
                Nama : {{ auth()->user()->nama }}
            </p>

            <!-- NIS -->
            <p class="text-red-500 text-sm mb-4">
                NIS : {{ auth()->user()->username }}
            </p>

            <form method="POST" action="{{ route('member.store') }}">
                @csrf

                <!-- Alamat -->
                <div class="mb-4">
                    <label class="block mb-1">Alamat</label>
                    <textarea name="alamat"
                        placeholder="Masukan Alamat Anda"
                        class="w-full border rounded-lg px-3 py-2"
                        required></textarea>
                </div>

                <!-- No Telp -->
                <div class="mb-4">
                    <label class="block mb-1">No Telepon</label>
                    <input type="text" name="no_telp"
                        placeholder="Masukan Nomor Telepon Anda"
                        class="w-full border rounded-lg px-3 py-2"
                        required>
                </div>

                <!-- Button -->
                <button type="submit"
                    class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700">
                    REGISTER
                </button>
            </form>

        </div>
    </div>
</x-app-layout>