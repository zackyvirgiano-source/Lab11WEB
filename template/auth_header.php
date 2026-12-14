<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Autentikasi - Aplikasi Modular PHP</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .auth-box {
            background: white;
            width: 100%;
            max-width: 400px;
            padding: 30px;
            border-top: 5px solid #173f75;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .auth-box h2 {
            margin-top: 0;
            color: #173f75;
        }

        label {
            font-size: 14px;
            font-weight: bold;
        }

        input {
            padding: 10px;
            margin: 5px 0 14px;
            width: 100%;
            box-sizing: border-box;
        }

        button {
            background: #173f75;
            color: white;
            padding: 10px 18px;
            border: none;
            cursor: pointer;
            width: 100%;
        }

        .error {
            background: #fdecea;
            color: #b71c1c;
            padding: 10px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .success {
            background: #e8f5e9;
            color: #1b5e20;
            padding: 10px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .auth-link {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
        }
    </style>
</head>

<body>

<div class="auth-box">
