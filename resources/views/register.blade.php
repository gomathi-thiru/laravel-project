<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

    <h2>User Registration</h2>

    <form method="POST" action="/register">

        @csrf

        <label>Name:</label>
        <input type="text" name="name">
<!-- behind worked csrf <input type="hidden" name="_token" value="generated_csrf_token"> -->
        <button type="submit">Register</button>

    </form>

</body>
</html>