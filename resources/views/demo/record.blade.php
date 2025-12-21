<!DOCTYPE html>
<html>
<head>
<style>
table {
  border-collapse: collapse;
  width: 100%;
}

th, td {
  padding: 8px;
  text-align: left;
  border-bottom: 1px solid #ddd;
}

tr:hover {background-color: coral;}
</style>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
</head>
<body>

<h2>All records </h2>

<table>
  <tr>
    <th>First Name</th>
    <th>Email</th>\
    <th>Action</th>
  </tr>
  @foreach ($users as $user)
    <tr>
    <td>{{$user->name}}</td>
    <td>{{$user->email}}</td>
    <td colspan="2">
      <a href="{{ route('delete',['id'=>$user->id]) }}" class="btn btn-danger">Delete</a>
      <a href="{{ route('edit',['id'=>$user->id]) }}" class="btn btn-success">Update</a>
    </td>
  </tr>
  @endforeach
  
</table>

</body>
</html>


