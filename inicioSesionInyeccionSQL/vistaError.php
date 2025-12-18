<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Error</title>
    <style>
        body {
            margin: 0;
            height: 100vh;
            background: linear-gradient(135deg, #2c0e0e, #7a1f1f);
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
            color: #fff;
        }

        .error-box {
            background: #111;
            padding: 40px;
            width: 360px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 0 30px rgba(0,0,0,0.7);
        }

        .error-box h1 {
            font-size: 50px;
            margin: 0;
            color: #ff4c4c;
        }

        .error-box h2 {
            margin: 10px 0 20px;
        }

        .error-box p {
            font-size: 14px;
            color: #ddd;
            margin-bottom: 25px;
        }

        .error-box a {
            display: inline-block;
            padding: 10px 20px;
            background: #ff4c4c;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.3s;
        }

        .error-box a:hover {
            background: #ff7070;
        }
    </style>
</head>
<body>

<div class="error-box">
    <h1>❌</h1>
    <h2>Error</h2>
    <p>
        <?php echo $mensaje ?>
    </p>

    <a href="index.html">Volver al inicio de sesión</a>
</div>

</body>
</html>