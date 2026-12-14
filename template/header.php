
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Aplikasi Modular PHP</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f6f9;
        }

        header {
            background: #173f75;
            color: white;
            padding: 20px;
        }

        .layout {
            display: flex;
            min-height: 75vh;
        }

        nav {
            width: 200px;
            background: #e1e8f0;
            padding: 20px;
        }

        nav a {
            display: block;
            padding: 12px;
            margin-bottom: 8px;
            background: white;
            color: #173f75;
            text-decoration: none;
        }

        main {
            flex: 1;
            padding: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #173f75;
            color: white;
        }

        input, textarea, select {
            padding: 8px;
            margin: 5px 0 12px;
            width: 100%;
            box-sizing: border-box;
        }

        button {
            background: #173f75;
            color: white;
            padding: 10px 18px;
            border: none;
            cursor: pointer;
        }


        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .topbar a {
            color: white;
        }

        .error, .success {
            padding: 10px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .error {
            background: #fdecea;
            color: #b71c1c;
        }

        .success {
            background: #e8f5e9;
            color: #1b5e20;
        }

        .cards {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
        }

        .card {
            background: white;
            border-left: 5px solid #173f75;
            padding: 15px 25px;
        }

        .card span {
            display: block;
            font-size: 14px;
            color: #555;
        }

        .card strong {
            font-size: 28px;
            color: #173f75;
        }

        .panel {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            max-width: 450px;
        }

        form.inline {
            display: flex;
            gap: 6px;
        }

        form.inline select {
            margin: 0;
        }

        nav hr {
            border: 0;
            border-top: 1px solid #b9c4d2;
            margin: 15px 0;
        }

        footer {
            background: #173f75;
            color: white;
            text-align: center;
            padding: 15px;
        }
    </style>
</head>

<body>

<header>
    <div class="topbar">
        <div>
            <h1>Aplikasi Modular PHP</h1>
            <p>Pengelolaan Data Artikel</p>
        </div>

        <?php if (Auth::check()): ?>
        <div>
            <?= htmlspecialchars(Auth::user()["nama"]) ?>
            (<?= htmlspecialchars(Auth::user()["role"]) ?>)
            |
            <a href="<?= Auth::BASE ?>/auth/logout">Logout</a>
        </div>
        <?php endif; ?>
    </div>
</header>

<div class="layout">

<?php include __DIR__ . "/sidebar.php"; ?>

<main>
