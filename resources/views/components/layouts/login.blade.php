<div>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login</title>
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
        <style>
            body {
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                background: linear-gradient(135deg, #2c3e50, #bdc3c7);
            }

            #login-btn {
                width: 100%;
                border: none;
                border-radius: 10px;
                padding: 12px;
                color: #fff;
                background: #000;
                border-radius: 10px;
                font-weight: bold;
                cursor: pointer;
                transition: 0.3s;
            }

            .login-btn button:hover {
                background: #333;
            }

            .login-container {
                width: 350px;
                padding: 40px;
                border-radius: 20px;
                background: rgba(255, 255, 255, 0.1);
                /* transparan */
                backdrop-filter: blur(10px);
                /* efek kaca */
                -webkit-backdrop-filter: blur(10px);
                /* biar support di Safari */
                box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
                border: 1px solid rgba(255, 255, 255, 0.2);
                color: #fff;
                text-align: center;
            }

            .login-header {
                text-align: center;
                margin-bottom: 30px;
            }

            .login-header img {
                width: 100px;
                height: 100px;
                object-fit: contain;
                margin-bottom: 10px;
                background: linear-gradient(135deg, #667eea, #764ba2);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;

            }

            .login-header h2 {
                margin-bottom: 0;
                font-weight: bold;
                color: #343a40;
            }

            .form-group {
                margin-bottom: 1.5rem;
            }

            .form-control:hover {
                color: #000;

            }

            .btn-login {
                width: 100%;
                border-radius: 50px;
                padding: 10px;
            }

            .text-center {
                margin-top: 20px;
            }

            .text-center a {
                color: #fff;
            }
        </style>
    </head>

    <body>
        {{ $slot }}

        <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    </body>

    </html>
</div>