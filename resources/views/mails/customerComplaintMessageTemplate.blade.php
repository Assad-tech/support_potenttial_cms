<!DOCTYPE html>
<html>

<head>
    <title>Customer Complaint</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            padding: 30px;
        }

        .email-card {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            background-color: #f8f9fa;
        }

        .btn-reply {
            display: inline-block;
            margin-top: 20px;
            background-color: #0d6efd;
            color: #fff !important;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="email-card">
        <h2>New Customer Complaint</h2>
        <p>A new customer complaint message has been received:</p>

        <ul class="list-group mb-3">
            <li class="list-group-item"><strong>First Name:</strong> {{ $data['first_name'] }}</li>
            <li class="list-group-item"><strong>Last Name:</strong> {{ $data['last_name'] }}</li>
            <li class="list-group-item"><strong>Address:</strong> {{ $data['address'] }}</li>
            <li class="list-group-item"><strong>Phone:</strong> {{ $data['phone'] }}</li>
            <li class="list-group-item"><strong>Email:</strong> {{ $data['email'] }}</li>
        </ul>

        <div class="mb-3">
            <strong>Summary of Complaint:</strong>
            <p>{{ $data['summary'] }}</p>
        </div>

        <a href="mailto:{{ $data['email'] }}" class="btn-reply">Reply to Customer</a>

        <p class="mt-4">Thanks,<br>{{ config('app.name') }}</p>
    </div>
</body>

</html>
