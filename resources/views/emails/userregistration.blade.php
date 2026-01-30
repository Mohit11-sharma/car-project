<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Blog Project - Registration Successful</title>
</head>

<body>
  <h1>Welcome to Blog Project</h1>
  <p>Dear {{ $details['name'] }},</p>
  <p>Thank you for registering with us. We are excited to have you on board!</p>
  <p>Your registration was successful, and you can now log in using your email: {{ $details['email'] }}.</p>
  <p>Best regards,<br/>
    The Blog Project Team</p>
</body>

</html>
