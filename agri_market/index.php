<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Agri-Market</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
        font-family: 'Poppins', sans-serif;
        height: 100vh;
        background: url('images/myfarm.jpg') no-repeat center center fixed;
        background-size: cover;
        display: flex;
        justify-content: center;
        align-items: center;
        overflow: hidden;
    }

    .overlay {
        position: absolute;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.45);
        z-index: 1;
    }

    .container-box {
        position: relative;
        z-index: 2;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(12px);
        padding: 60px 80px;
        border-radius: 25px;
        text-align: center;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.4);
        border: 1px solid rgba(255, 255, 255, 0.3);
        transition: transform 0.4s ease;
    }

    .container-box:hover {
        transform: translateY(-10px);
    }

    .container-box h1 {
        font-size: 3rem;
        color: #fff;
        margin-bottom: 35px;
        text-shadow: 0 0 15px rgba(0, 255, 100, 0.9);
        animation: glow 2s infinite alternate;
    }

    @keyframes glow {
        from { text-shadow: 0 0 10px #a8e063, 0 0 20px #56ab2f; }
        to { text-shadow: 0 0 20px #9be15d, 0 0 40px #56ab2f; }
    }

    .btn-custom {
        margin: 12px;
        padding: 15px 45px;
        border-radius: 50px;
        font-size: 1.2rem;
        font-weight: 600;
        color: #fff;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease-in-out;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .btn-custom i { margin-right: 10px; }

    .btn-signin {
        background: linear-gradient(135deg, #56ab2f, #a8e063);
    }

    .btn-register {
        background: linear-gradient(135deg, #36d1dc, #5b86e5);
    }

    .btn-custom:hover {
        transform: scale(1.1);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
    }

    footer {
        position: absolute;
        bottom: 10px;
        width: 100%;
        text-align: center;
        color: #fff;
        font-size: 0.9rem;
        z-index: 2;
        opacity: 0.8;
    }
</style>
</head>

<body>
<div class="overlay"></div>

<div class="container-box">
    <h1><i class="fas fa-seedling"></i> Welcome to Agri-Market</h1>
    <a href="login.php" class="btn btn-custom btn-signin"><i class="fas fa-sign-in-alt"></i> Sign In</a>
    <a href="register.php" class="btn btn-custom btn-register"><i class="fas fa-user-plus"></i> Register</a>
</div>
</body>
</html>
