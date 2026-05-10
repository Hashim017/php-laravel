<!doctype html>
<html lang="en">

<head>
    <title>Customers Trash List</title>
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
                ⚡
                @if (session()->has('customer_name'))
                {{session()->get('customer_name')}}
                @else
                Hashflicks
                @endif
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
    <div class="container mt-5">
        <a href="{{ route('customer.view') }}">
            <button class="btn btn-secondary d-inline-block m-2 float-right">View All Customers</button>
        </a>
        <h1>Customer Trash List</h1>
        <table class="table table-bordered">

            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>City</th>
                    <th>State</th>
                    <th>Birth Date</th>
                    <th>Gender</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($customers as $customer)
                <tr>
                    <td>{{ $customer->customer_name }}</td>
                    <td>{{ $customer->email }}</td>
                    <td>{{ $customer->phone }}</td>
                    <td>{{ $customer->address }}</td>
                    <td>{{ $customer->city }}</td>
                    <td>{{ $customer->state }}</td>
                    <td>{{ $customer->birth_date }}</td>
                    <td>
                        @if($customer->gender == 'M')
                        Male
                        @elseif($customer->gender == 'F')
                        Female
                        @else
                        Other
                        @endif
                    </td>
                    <td>
                        @if($customer->is_active == 1)
                        {{ $customer->is_active == 0 }}
                        @endif
                        <a href="">
                            <span class="badge badge-secondary">Inactive</span>
                        </a>

                    </td>
                    <td>
                        <a href="{{ route('customer.force-delete', ['id' => $customer->customer_id]) }}">

                            <button class="btn btn-sm btn-danger mb-2">Delete</button>
                        </a>
                        <a href="{{ route('customer.restore', ['id' => $customer->customer_id]) }}">

                            <button class="btn btn-sm btn-warning">Restore</button>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>

</html>