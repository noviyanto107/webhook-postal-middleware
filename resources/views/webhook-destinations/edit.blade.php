<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Webhook Destination</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h1>Edit Webhook Destination</h1>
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

                <form action="{{ route('webhook-destinations.update', $webhookDestination->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="sender_email" class="form-label">Sender Email</label>
                        <input type="email" class="form-control @error('sender_email') is-invalid @enderror" 
                               id="sender_email" name="sender_email" 
                               value="{{ old('sender_email', $webhookDestination->sender_email) }}" required>
                        @error('sender_email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="target_url" class="form-label">Target Webhook URL</label>
                        <input type="url" class="form-control @error('target_url') is-invalid @enderror" 
                               id="target_url" name="target_url" 
                               value="{{ old('target_url', $webhookDestination->target_url) }}" required>
                        @error('target_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="secret_key" class="form-label">Secret Key</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="secret_key" 
                                   value="{{ $webhookDestination->secret_key }}" readonly>
                            <button class="btn btn-outline-secondary" type="button" onclick="copyToClipboard()">Copy</button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="is_active" class="form-check-label">
                            <input type="checkbox" class="form-check-input" id="is_active" name="is_active" 
                                   value="1" {{ $webhookDestination->is_active ? 'checked' : '' }}>
                            Active
                        </label>
                    </div>

                    <div>
                        <button type="submit" class="btn btn-success">Update</button>
                        <a href="{{ route('webhook-destinations.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function copyToClipboard() {
            const secretKey = document.getElementById('secret_key');
            secretKey.select();
            document.execCommand('copy');
            alert('Secret key copied to clipboard!');
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>