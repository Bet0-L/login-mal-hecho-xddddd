<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio</title>
</head>
<style>
    button{
        height: 40px;
        width: 140px;
        cursor: pointer;
        border: none;
        border-radius: 120px;
        background-color: transparent;
        color: #fff;
        border: 2px solid #fff;
        font-weight: bold;
        font-size: 16px;
    }
    button:hover{
        transform: scale(1.1);
        background-color: #fff;
        color:#dbba89ff;
    }
</style>
<body style="background-image: url('../images/bg_not_loged.png'); background-size: cover; background-repeat: no-repeat;">
    <div style="width: 100%; height: 60px; display: flex; justify-content: space-between; padding: 15px 0px">
        <img src="/images/text_log.png" style="height: 50px; margin-left: 20px">
        <div style="display: flex; gap: 15px;padding: 10px 20px;"> 
        <div style="display: flex; gap: 15px;padding: 10px 20px;"> 
    @if (Route::has('login'))
        <nav class="flex items-center justify-end gap-4">
            @auth
                
                <a href=""></a>
                    <button>Dashboard</button> 
                </a>
            @else
            <a href="/google-auth/redirect"> <button>Google</button> </a>
                <a href="{{ route('login') }}">
                    <button>Login</button> 
                </a>

                @if (Route::has('register'))
                    <a href="{{ route('register') }}">
                        <button>Sign Up</button> 
                    </a>
                @endif
            @endauth
        </nav>
    @endif
</div>
        </div>
    </div>
    <div style="display:flex;justify-content: center; align-items: center; margin: 50px auto;width:50%; flex-direction: column;">
        <h1 style="color: #fff; font-size: 80px; font-family: Arial;">Hola!, Esta es mi pagina</h1>
        <p style= "color: #fff; font-size: 16px; font-family:Arial; font-weight: bold; justify: center;">Es necesario que inicies sesion o te registres para poder acceder a NADA,</p>
        <p style= "color: #fff; font-size: 16px; font-family:Arial; font-weight: bold; justify: center;">esta cosa esta vacia bro, que esperabas?</p>
    </div>
</body>
</html>