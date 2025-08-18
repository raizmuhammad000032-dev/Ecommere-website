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
            <div class="col-sm-6 offset-3 ">
                <div class="card bg-dark">
                    <div class="card-header text-center ">
                     <h4 class="text-warning">Login First</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{url('login')}}" method="post">
                            @csrf
                            <div class="form-group">
                                <label for="">email:</label>
                                <input type="email" name="email" id="" class="form-control">

                            </div>
                            <div class="form-group">
                                <label for="">password:</label>
                                <input type="password" name="password" id="" class="form-control">

                            </div>
                            <small><a href="{{url('forget')}}" class="btn btn-primary btn-sm mt-3 text-white">Forget password</a></small>
                            <button type="submit" class="btn btn-success mt-4 w-100 "><b class="text-warning">Submit</b> </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>