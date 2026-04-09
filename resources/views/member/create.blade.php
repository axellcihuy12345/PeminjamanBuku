<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Member</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="d-flex justify-content-center align-items-center vh-100">

    <div class="card shadow-sm border-0" style="width: 100%; max-width: 500px;">
        <div class="card-body">

            <h4 class="text-center mb-4">REGISTER MEMBER</h4>

            <h6 class="fw-semibold mb-3">IDENTITAS SISWA</h6>

            <!-- DATA USER -->
            <p class="text-danger mb-1">
                Nama : {{ auth()->user()->nama }}
            </p>

            <p class="text-danger mb-3">
                NIS : {{ auth()->user()->username }}
            </p>

            <form method="POST" action="{{ route('member.store') }}">
                @csrf

                <!-- Alamat -->
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat"
                              class="form-control"
                              placeholder="Masukan Alamat Anda"
                              required></textarea>
                </div>

                <!-- No Telp -->
                <div class="mb-3">
                    <label class="form-label">No Telepon</label>
                    <input type="text"
                           name="no_telp"
                           class="form-control"
                           placeholder="Masukan Nomor Telepon Anda"
                           required>
                </div>

                <!-- BUTTON -->
                <button class="btn btn-success w-100">
                    Register
                </button>

            </form>

        </div>
    </div>

</div>

</body>
</html>