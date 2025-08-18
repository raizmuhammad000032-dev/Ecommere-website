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
            @if(session()->has('success'))
            <div class="alert alert-danger">{{session()->get('success')}}</div>
            @endif
            <div class="col-sm-6 offset-3 ">
                <div class="card bg-dark">
                    <div class="card-body">
                        <form action="{{url('password_update')}}" method="post">
                            @csrf
                            <div class="text-warning text-center">
                                <h3 class="text-primary">new password</h3>
                            </div>
                            <div class="form-group">
                                <label for="">Password:</label>
                                <input type="password" name="password" id="" class="form-control">
                                <input type="hidden" name="token" id="" class="form-control" value="{{$token}}">

                            </div>
            
                            <button type="submit" class="btn btn-success mt-4 w-100 "><b class="text-warning">update password</b> </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>