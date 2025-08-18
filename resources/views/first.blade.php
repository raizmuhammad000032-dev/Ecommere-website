<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>first class of laravel</title>
    <link rel="stylesheet" href="{{ url('public/assests/bootstrap.min.css') }}">
</head>
<body>
    <div class="container mt-4">
        <div class="row">
            <div class="col-sm-4">
                <div class="card">
                    <div class="card-body ">
                        {{$name}}
                        <h2>{{$a }} </h2>
                        <h2>{{$b }} </h2>
                        <h2>{{$a+$b }} </h2>
                    </div>
                </div>
            </div>
           
        </div>
    </div>
</body>
</html>