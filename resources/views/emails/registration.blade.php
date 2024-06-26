<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Confirmation</title>
</head>
<body>
    <p>Hello {{ $user->name }},</p>
    <p>Welcome to social! Your account has been created successfully. Your login credentials are:</p>
    <p>Email: {{ $user->email }}</p>
    <p>Password: {{ $password }}</p>
    <p>Please keep this email for your records and login to your account to change your password if needed.</p>
    <p>Thank you for joining us!</p>
</body>
</html>