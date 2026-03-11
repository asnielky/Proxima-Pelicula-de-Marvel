<?php

const API_URL = "https://whenisthenextmcufilm.com/api";
#Inicializar una nueva sesion de curl; ch = curl handle
$ch = curl_init(API_URL);
//indicar que queremos recibir el resultado de la peticion no mostrarla en pantalla
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
/* Ejecutar la peticion
y guardamos el resultado 
*/
$result = curl_exec($ch);
$data = json_decode($result, true);
curl_close($ch);

?>

<head>
    <meta charset="UTF-8">
    <title>La proxima pelicula de Marvel</title>
    <meta name="description" content="La proxima pelicula de Marvel">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.classless.min.css">

</head>

<main>
    <!--esta es la consulta a la API
    <pre style="font-size: 10px; overflow: scroll; height: 250px">
        <?php var_dump($data); ?>
    </pre>
    -->
    <section>
        <img
            src="<?= $data["poster_url"]; ?> " width=" 300" alt="Poster de <?= $data["title"] ?>" style="border-radius: 16px;">
    </section>

    <hgroup>
        <h3> <?= $data["title"]?> Se estrena en <?= $data["days_until"] ?> dias</h3>
        <p>Fecha de Estreno: <?= $data["release_date"] ?></p>
        <p>La siguiente es.:: <?= $data["following_production"]["title"] ?> ::.</p>
    </hgroup>
</main>


<style>
    :root {
        color-scheme: ligth dark;
    }

    section {
        display: flex;
        justify-content: center;
        text-align: center;
    }

    hgroup {
        display: flex;
        flex-direction: column;
        justify-content: center;
        text-align: center;
    }

    img {
        margin: 0 auto;
    }

    body {
        display: grid;
        place-content: center;
    }
</style>