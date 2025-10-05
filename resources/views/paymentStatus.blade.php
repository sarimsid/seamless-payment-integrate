<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Transaction Details</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons (optional) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            max-width: 480px;
            margin: auto;
        }
        .qr-img {
            border: 1px solid #ddd;
            padding: 10px;
            background: white;
        }
        code {
            word-break: break-all;
        }
    </style>

    <script>
        function checkStatus() {
            fetch(`/check-status/{{ $token }}`)
                .then(res => res.json())
                .then(data => {
                    const el = document.getElementById('status');
                    el.innerText = data.status || 'Pending';
                    el.className = 'badge ' + (data.status === 'Pending' ? 'bg-warning text-dark' : 'bg-success');
                })
                .catch(err => {
                    alert('Error checking status. Please try again.');
                });
        }
    </script>
</head>

<body class="py-2">

    <div class="container">
        <div class="card shadow-sm p-4">
            <h4 class="text-center mb-4">
                <i class="bi bi-currency-rupee"></i> Complete Your Payment
            </h4>

            <div class="text-center mb-3">
                <strong>Amount:</strong>
                <h5 class="text-success mb-0">₹{{ $amount }}</h5>
            </div>

            <div class="text-center mb-4">
                <img src="data:image/png;base64,{{ $qr }}" alt="QR Code" class="qr-img img-fluid" style="max-width: 250px;">
            </div>

            <div class="text-center mb-4">
                <a href="{{ $upi_link }}" class="btn btn-success w-100 mb-2" target="_blank">
                    <i class="bi bi-upc-scan"></i> Pay via UPI
                </a>
                <div class="small text-muted">
                    <strong>UPI Link:</strong>
                    <code>{{ $upi_link }}</code>
                </div>
            </div>

            <div class="text-center mb-3">
                <p>
                    <strong>Transaction Status:</strong>
                    <span id="status" class="badge {{ $status == 'Pending' ? 'bg-warning text-dark' : 'bg-success' }}">
                        {{ $status }}
                    </span>
                </p>
                <button onclick="checkStatus()" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-arrow-clockwise"></i> Refresh Status
                </button>
            </div>

            <div class="alert alert-info small text-center mt-4">
                Please complete the payment in your UPI app and click "Refresh Status".
            </div>
        </div>
    </div>

</body>
</html>
