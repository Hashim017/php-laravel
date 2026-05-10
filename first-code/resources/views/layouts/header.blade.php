<!doctype html>
<html lang="en">

<head>
  @stack('title')
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container">

      <!-- Logo -->
      <a class="navbar-brand fw-bold text-warning" href="{{ url('/') }}">
        ⚡ Hashflicks
      </a>

      <!-- Mobile Toggle -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Links -->
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">

          <li class="nav-item">
            <a class="nav-link active" href="{{ url('/') }}">Home</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="{{ url('/customers') }}">Register</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="{{ url('/customers/view') }}">Customers</a>
          </li>

        </ul>
      </div>

    </div>
  </nav>
  <h1 class="text-center">Welcome to Our Website</h1>