<!DOCTYPE html>
<html>
<head>
    <title>Update Student</title>
</head>
<body>

    <h2>Update Student Record</h2>

    <form action="/student/update" method="POST">
        
        @csrf
        
        @method('PUT')
     
        <input type="text" name="name" placeholder="Enter Name">
        <button type="submit">Update</button>
        
    </form>

</body>
</html>