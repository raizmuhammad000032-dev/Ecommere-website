<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>data fetch from database</title>
    <link rel="stylesheet" href="{{ url('public/assests/bootstrap.min.css') }}">

</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-sm-8 mx-auto mt-4">
                <div class="card">
                     <a href="{{url('user/add')}}" class="btn btn-info btn-large">+ADD</a>
                    <div class="card-body">
                        <table class="table table-bordered table-responsive table-hover">
                                <thead>
                                    <tr class="text-center">
                                        <th>name</th>
                                        <th>email</th>
                                        <th>phone</th>
                                        <th>image</th>
                                        <th>action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($users as $user)
                                    <tr> 
                                        <td>{{$user->name}}</td>
                                        <td>{{$user->email}}</td>
                                        <td>{{$user->phone}}</td>
                                        <td><img src="{{url('public/user/',$user->image)}}" alt="" width="100"></td>
                                        <td>
                                            <a href="{{url('user/edite',$user->id)}}" class="btn btn-primary btn-sm">Edit</a>
                                            <a href="{{url('user/delete',$user->id)}}" class="btn btn-danger btn-sm">X</a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                        </table>
                    </div>
                </div>
               
            </div>
        </div>
    </div>
</body>
</html>