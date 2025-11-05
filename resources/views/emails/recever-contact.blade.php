<!DOCTYPE html>
<html>
<head>
    <title>Contact depuis Khaleen Schools</title>
</head>
<body>
    <h1>Contact depuis Khaleen Schools</h1>
    <h2 style="color: blueviolet">Sujet : {{ $subject }}</h2>
    <h2>Nom : {{ $full_name }}</h2>
    <p>E-mail : <a href="mailto:{{ $email }}">{{ $email }}</a></p>
    <p>Tel : <a href="tel:{{ $phone }}">{{ $phone }}</a></p>
    <hr>
    <h3>Message : </h3>
    <p style="text-align: justify; border: 2px solid blue;"> {{ $message_content }}</p>
</body>
</html>

