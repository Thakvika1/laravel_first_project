
@include('layouts.header');

<body>
    <h1>This is homepage</h1>
    <h3>Name : {{ $my_info['name'] }}</h3>
    <h3>Phone : {{ $my_info['phone'] }}</h3>
    <h3>Age : {{ $my_info['age'] }}</h3>
    <h3>Address : {{ $my_info['address'] }}</h3>

    <hr>


    <div class="container-fruid">
        <div class="row">
            <div class="col-8">
                <h1>Student Lists</h1>
                <table class="table table-sm table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Age</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($students as $i => $student)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $student['name'] }}</td>
                                <td>{{ $student['age'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="col"></div>
    </div>

    {{-- <div class="container-fruid">
        <div class="row">
            <div class="col-8">
                <table class="table table-sm table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Age</th>
                        </tr>
                    </thead>
                    <tbody>
                        @for ($i = 0; $i < count($students); $i++)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $students[$i]['name'] }}</td>
                                <td>{{ $students[$i]['age'] }}</td>
                            </tr>
                        @endfor
                    </tbody>
                </table>
            </div>
        </div>
    </div> --}}




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>
