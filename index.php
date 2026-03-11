<?php
    $name = "Asnielky";
    $isDev = true;
    $edad = 35;
    #$newEdad = 44 . $edad; # el . es para concatenar

    define('LOGO_URL', 'https://upload.wikimedia.org/wikipedia/commons/thumb/2/27/PHP-logo.svg/1280px-PHP-logo.svg.png');
    $outpot = "Hola soy $name, tengo $edad annos de edad. 😜";

    const NOMBRE ="Asnielky";

    $isOld = $edad > 40;

    #if ($isOld){
    #    echo "<h2>Eres viejo, Lo siento</h2>";
    #} else {
    #    echo "<h2>Eres joven, felixidad</h2>";
    #}

    #$outputAge = $isOld
    #    ? 'Eres viejo, lo siento'
    #    : 'Eres joven, felisidades';

    $outputAge = match (true){
        $edad < 2  => "Eres un BB, $name 👶",
        $edad < 10 => "Eres un ninno, $name 🧒",
        $edad < 18 => "Eres un adolescente, $name 🧑‍🎓",
        $edad < 30 => "Eres un adulto joven, $name 🧑",
        default    => "Eres un adulto, $name 👨‍🦳",
    };
    
    $mejoresLenguajes = ["PHP", "JavaScript", "Python"];
    $mejoresLenguajes[3] = "Java";
    $mejoresLenguajes[] = "TypeScript"; #no agregar indice refiere a la ultima posicion

    $person = [
        "name" => "Asnielky",
        "edad" => 35,
        "isDev" => true,
        "lenguajes" => ["PHP", "Java", "JavaScript"],
    ];
    $person["name"] = "Aaron";
    $person["lenguajes"][] = "Python";
?>

<ul>
    <?php foreach($mejoresLenguajes as $key => $lenguajes): ?>
        <li><?= $key . " " . $lenguajes ?></li>
    <?php endforeach; ?>    
</ul>

<h3>El mejor lenguaje es <?= $mejoresLenguajes[1] ?></h3>
<h3><?= $person["edad"] ?></h3>
<h2><?= $outputAge ?></h2>

<img src="<?= LOGO_URL ?>" alt ="PHP Logo" width="200">
<h1>
<?php echo $outpot ?>
</h1>

<style>
    :root {
        color-scheme: ligth dark;
    }

    body {
        display: grid;
        place-content: center;
    }
</style>