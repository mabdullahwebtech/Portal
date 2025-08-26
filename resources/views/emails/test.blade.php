<!-- resources/views/emails/test.blade.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Email</title>
</head>
<body>
    <h1>Hello, This is a Test Email</h1>
    <p>{{ isset($message) ? $message : 'No message found' }}</p>  <!-- Check if $message is set -->
</body>
</html>
