<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Seamless Pay - Product Checkout</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .product-card {
            max-width: 400px;
            margin: 40px auto;
        }
        .product-image {
            max-height: 250px;
            object-fit: cover;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="card product-card shadow-sm">
            <img src={{'images/logo.jpg'}} class="card-img-top product-image" alt="Product Image">
            <div class="card-body text-center">
                <h4 class="card-title">Sun Glass</h4>
                <p class="card-text text-muted">High-quality Sun Glass for instant use. Fast delivery, it Protect Your Eyes from UV rays, easy to use and secure payment.</p>
                <h5 class="text-success mb-4">₹899</h5>

                <form method="POST" action="/create-payment">
                    @csrf
                    <input type="hidden" name="price" value="899">
                    <button type="submit" class="btn btn-primary btn-lg w-100">Pay Now</button>
                </form>
            </div>
        </div>
    </div>

</body>
</html>
