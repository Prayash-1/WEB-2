<!DOCTYPE html>
<html>
<head>
    <title>Registration Details</title>
</head>
<body>
    <h2>Registration Successful</h2>
    <p><strong>Name:</strong> {{ $student['name'] }}</p>
    <p><strong>Email:</strong> {{ $student['email'] }}</p>
    <p><strong>Phone:</strong> {{ $student['phone'] }}</p>
    <p><strong>Course:</strong> {{ $student['course'] }}</p>
    <a href="{{ route('register.create') }}">Register Another Student</a>
</body>
</html>