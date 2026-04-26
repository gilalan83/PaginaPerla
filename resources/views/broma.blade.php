<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Una pregunta importante 💍</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background-image: url('/images/Background.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Georgia', serif;
        }

        .card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(8px);
            border-radius: 24px;
            padding: 48px 56px;
            text-align: center;
            box-shadow: 0 8px 40px rgba(0,0,0,0.25);
            max-width: 480px;
            width: 90%;
        }

        .card h1 {
            font-size: 2.2rem;
            color: #c2185b;
            margin-bottom: 28px;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }

        .card img.kitty {
            width: 200px;
            border-radius: 16px;
            margin-bottom: 32px;
        }

        .botones {
            display: flex;
            justify-content: center;
            gap: 24px;
        }

        .btn-si {
            background-color: #e91e8c;
            color: white;
            border: none;
            padding: 14px 36px;
            font-size: 1.1rem;
            border-radius: 50px;
            cursor: pointer;
            transition: transform 0.1s, background 0.2s;
            font-family: inherit;
        }

        .btn-si:hover {
            background-color: #c2185b;
            transform: scale(1.05);
        }

        .btn-no {
            background-color: #9e9e9e;
            color: white;
            border: none;
            padding: 14px 36px;
            font-size: 1.1rem;
            border-radius: 50px;
            cursor: pointer;
            font-family: inherit;
            position: relative;
        }

        .overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.6);
            align-items: center;
            justify-content: center;
            z-index: 999;
        }

        .overlay.active {
            display: flex;
        }

        .popup {
            background: white;
            border-radius: 20px;
            padding: 32px;
            text-align: center;
            max-width: 380px;
            width: 90%;
            box-shadow: 0 8px 40px rgba(0,0,0,0.4);
            animation: popIn 0.3s ease;
        }

        @keyframes popIn {
            from { transform: scale(0.7); opacity: 0; }
            to   { transform: scale(1);   opacity: 1; }
        }

        .popup h2 {
            color: #c2185b;
            font-size: 3rem;
            margin-bottom: 20px;
        }

        .popup img {
            width: 240px;
            border-radius: 16px;
        }

        .popup .btn-cerrar {
            margin-top: 20px;
            background: #e91e8c;
            color: white;
            border: none;
            padding: 10px 28px;
            border-radius: 50px;
            cursor: pointer;
            font-size: 1rem;
            font-family: inherit;
        }
    </style>
</head>
<body>

    <div class="card">
        <h1>Hola, ¿nos casamos? 💍</h1>
        <img class="kitty" src="/images/HelloKitty.jpg" alt="Hello Kitty">
        <div class="botones">
            <button class="btn-si" onclick="abrirPopup()">Sí 💕</button>
            <button class="btn-no" id="btnNo">No</button>
        </div>
    </div>

    <div class="overlay" id="overlay">
        <div class="popup">
            <h2>&lt;3</h2>
            <img src="/images/Alan.jpg" alt="Alan">
            <br>
            <button class="btn-cerrar" onclick="cerrarPopup()">Te ganaste un matcha c:</button>
        </div>
    </div>

    <script>
        const btnNo = document.getElementById('btnNo');

        btnNo.addEventListener('mouseover', escapar);
        btnNo.addEventListener('touchstart', escapar);

        function escapar() {
            const w = btnNo.offsetWidth;
            const h = btnNo.offsetHeight;
            const margin = 16;

            const maxX = window.innerWidth  - w - margin;
            const maxY = window.innerHeight - h - margin;

            const nuevoX = Math.min(Math.max(margin, Math.random() * maxX), maxX);
            const nuevoY = Math.min(Math.max(margin, Math.random() * maxY), maxY);

            btnNo.style.position  = 'fixed';
            btnNo.style.left      = nuevoX + 'px';
            btnNo.style.top       = nuevoY + 'px';
            btnNo.style.transition = 'left 0.15s, top 0.15s';
        }

        function abrirPopup() {
            document.getElementById('overlay').classList.add('active');
        }

        function cerrarPopup() {
            document.getElementById('overlay').classList.remove('active');
        }
    </script>

</body>
</html>