<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <link rel="stylesheet" href="{{ url('public/assests/bootstrap.min.css') }}">
    <style>
        .card{
            border-radius: 10px;
        }
    </style>

</head>
<body>
    <div class="container mt-4 ">
        <div class="row">
            @if(session()->has('danger'))
            <div class="alert alert-danger">{{session()->get('danger')}}</div>
            @endif
            <div class="col-sm-6 offset-3 ">
                <div class="card bg-dark">
                    <div class="card-body">
                        <form action="{{url('forget')}}" method="post">
                            @csrf
                            <div class="text-warning text-center">
                                <h3 class="text-primary">Forgot</h3>
                            </div>
                            <div class="form-group">
                                <label for="">email:</label>
                                <input type="email" name="email" id="" class="form-control">

                            </div>
                         
                            <button type="submit" class="btn btn-success mt-4 w-100 "><b class="text-warning">send OTP</b> </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>