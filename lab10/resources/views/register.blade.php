<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
</head>
<body>
    <h2>Student Registration Form</h2>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('register.store') }}">
        @csrf
        <label>Full Name:</label><br>
        <input type="text" name="name" value="{{ old('name') }}" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" value="{{ old('email') }}" required><br><br>

        <label>Phone (10 digits):</label><br>
        <input type="text" name="phone" value="{{ old('phone') }}" required><br><br>

        <label>Course:</label><br>
        <input type="text" name="course" value="{{ old('course') }}" required><br><br>

        <button type="submit">Register</button>
    </form>
</body>
</html>