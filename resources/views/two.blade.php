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
            <div class="col-sm-6 offset-3 mt-4">
                <table class="table table-bordered">
                    <thead>
                        <tr class="text-center">
                            <th>name</th>
                            <th>email</th>
                            <th>phone</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr> 
                            <td>{{$user->name}}</td>
                            <td>{{$user->email}}</td>
                            <td>{{$user->phone}}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>