<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Webhook Destination</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h1>Tambah Webhook Destination</h1>
                <hr>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('webhook-destinations.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="sender_email" class="form-label">Sender Email</label>
                        <input type="email" class="form-control @error('sender_email') is-invalid @enderror" 
                               id="sender_email" name="sender_email" placeholder="noreply_dinkes@jakarta.go.id" 
                               value="{{ old('sender_email') }}" required>
                        @error('sender_email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="target_url" class="form-label">Target Webhook URL</label>
                        <input type="url" class="form-control @error('target_url') is-invalid @enderror" 
                               id="target_url" name="target_url" placeholder="https://api-dinkes.jakarta.go.id/webhook" 
                               value="{{ old('target_url') }}" required>
                        @error('target_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="alert alert-info">
                        <strong>ℹ️ Info:</strong> Secret key akan di-generate otomatis
                    </div>

                    <div>
                        <button type="submit" class="btn btn-success">Simpan</button>
                        <a href="{{ route('webhook-destinations.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>