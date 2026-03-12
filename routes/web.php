<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return '
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Ejemplo Laravel</title>
        <style>
            body{
                font-family: Arial, sans-serif;
                background:#f3f4f6;
                display:flex;
                justify-content:center;
                align-items:center;
                height:100vh;
                margin:0;
            }
            .card{
                background:white;
                padding:30px;
                border-radius:10px;
                text-align:center;
                box-shadow:0 4px 10px rgba(0,0,0,0.1);
                width:420px;
            }
            h1{
                color:#e3342f;
            }
            p{
                color:#555;
            }
        </style>
    </head>
    <body>
        <div class="card">
            <h1>¡Hola, Invitado!</h1>
            <p>Este es un ejemplo práctico de <b>Laravel</b> funcionando desde el servidor.</p>
            <p>Fecha del ejercicio: '.date("d/m/Y").'</p>
        </div>
    </body>
    </html>
    ';
});