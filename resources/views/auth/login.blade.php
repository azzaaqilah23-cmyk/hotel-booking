<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin LuxStay</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">


    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI',sans-serif;
        }

        body{
            background:#0d6efd;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .login-card{
            width:450px;
            background:white;
            border-radius:18px;
            overflow:hidden;
            box-shadow:0 15px 40px rgba(0,0,0,.2);
        }

        .card-header{
            background:#0047cc;
            padding:30px;
            text-align:center;
            border-bottom:4px solid #ffc107;
        }

        .admin-badge{
            background:#ffc107;
            color:#003b8f;
            padding:8px 15px;
            border-radius:20px;
            display:inline-block;
            font-size:12px;
            font-weight:bold;
            margin-bottom:15px;
        }

        .card-body{
            padding:40px;
        }


        .form-group{
            margin-bottom:20px;
        }

        .input-box{
            position:relative;
        }

        .input-box i{
            position:absolute;
            left:15px;
            top:50%;
            transform:translateY(-50%);
            color:#6c757d;
        }

        .input-box input{
            width:100%;
            padding:14px 14px 14px 45px;
            border:2px solid #dbe4ff;
            border-radius:10px;
            font-size:16px;
        }

        .input-box input:focus{
            border-color:#0d6efd;
            outline:none;
        }

        .btn-login{
            width:100%;
            background:#ffc107;
            color:#003b8f;
            border:none;
            padding:14px;
            border-radius:10px;
            font-size:18px;
            font-weight:bold;
            cursor:pointer;
        }

        .btn-login:hover{
            background:#ffca2c;
        }
    </style>
</head>
<body>

<div class="login-card">

    <div class="card-header">
        <div class="admin-badge">
            LOGIN
        </div>
    </div>

    <div class="card-body">

        <form method="POST" action="/login">
            @csrf

            <div class="form-group">
<div class="input-box">
                    <i class="fa-solid fa-envelope"></i>
                    <input type="email"
                           name="email"
                           placeholder="Masukkan email"
                           required>
                </div>
            </div>

            <div class="form-group">
<div class="input-box">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password"
                           name="password"
                           placeholder="Masukkan password"
                           required>
                </div>
            </div>

            <button type="submit" class="btn-login">
                Login
            </button>
        </form>

    </div>

</div>

</body>
</html>