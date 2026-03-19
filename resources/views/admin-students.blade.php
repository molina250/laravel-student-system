<!DOCTYPE html>
<html>
<head>
    <title>Admin Student Management</title>
</head>
<body>

    <h1>Admin Dashboard: Student List</h1>
    
    <ul>
        <li>1. Juan Dela Cruz</li>
        <li>2. Maria Clara</li>
        <li>3. Jose Rizal</li>
    </ul>

    <hr>

    <h2>Delete a Student</h2>
    <form action="/admin/student/delete" method="POST">
        @csrf
        @method('DELETE') <input type="number" name="student_id" placeholder="Enter Student ID">
        <button type="submit">Delete Student</button>
    </form>

</body>
</html>