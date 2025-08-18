<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>create user record</title>
    <link rel="stylesheet" href="{{ url('public/assests/bootstrap.min.css') }}">

</head>
<body>
    <div class="container">
        <div class="row">
            <div class="cols-m-3 mx-auto mt-4">
                <div class="card">
                    <div class="card-body">
                        <form action="{{url('user/update',$user->id)}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label for="">Name:</label>
                                <input type="text" class="form-control" name="name" value="{{$user->name}}">
                                <input type="hidden" class="form-control" name="id" value="{{$user->id}}">
                            </div>
                            <div class="form-group">
                                <label for="">Email:</label>
                                <input type="email" class="form-control" name="email" value="{{$user->email}}">
                            </div>
                            <div class="form-group">
                                <label for="">phone:</label>
                                <input type="text" class="form-control" name="phone" value="{{$user->phone}}">
                            </div>
                            <div class="form-group">
                                <label for="">image:</label>
                                <input type="file" class="form-control" name="file" >
                                <input type="hidden" class="form-control" name="old_file" value="{{$user->image}}">
                            </div>
                            <button type="submit" class="btn btn-primary mt-3">update</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>