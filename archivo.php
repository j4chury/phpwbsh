<?php
$servername = "localhost";
$username = "platafor_elkin";
$password = "Dragonete4356";
$dbname = "platafor_cea";

// Conexión
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Buscar estudiante
$busqueda = "";
$resultados = [];

if (isset($_GET['buscar'])) {
    $busqueda = $_GET['buscar'];

    $stmt = $conn->prepare("SELECT id, nombre, grado, identidad, foto FROM estudiante WHERE nombre LIKE ? OR id = ?");
    $like = "%" . $busqueda . "%";
    $stmt->bind_param("ss", $like, $busqueda);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $resultados[] = $row;
    }
}

// Ver detalle
$detalle = null;
if (isset($_GET['id'])) {
    $stmt = $conn->prepare("SELECT * FROM estudiante WHERE id = ?");
    $stmt->bind_param("i", $_GET['id']);
    $stmt->execute();
    $detalle = $stmt->get_result()->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Archivo de Estudiantes</title>

<style>
body {
    font-family: Arial;
    background: #0f172a;
    color: white;
    margin: 0;
}

header {
    background: #1e293b;
    padding: 20px;
    text-align: center;
    font-size: 24px;
}

.container {
    padding: 20px;
}

input {
    padding: 10px;
    width: 300px;
    border-radius: 5px;
    border: none;
}

button {
    padding: 10px 15px;
    background: #3b82f6;
    border: none;
    color: white;
    border-radius: 5px;
    cursor: pointer;
}

.resultado {
    background: #1e293b;
    margin-top: 10px;
    padding: 15px;
    border-radius: 10px;
}

.resultado a {
    color: #38bdf8;
    text-decoration: none;
}

.card {
    background: #1e293b;
    padding: 20px;
    border-radius: 15px;
    margin-top: 20px;
}

.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 10px;
}

.foto {
    width: 150px;
    border-radius: 10px;
}

</style>
</head>

<body>

<header>📁 Archivo de Estudiantes</header>

<div class="container">

<form method="GET">
    <input type="text" name="buscar" placeholder="Buscar por nombre o ID..." value="<?php echo $busqueda; ?>">
    <button type="submit">Buscar</button>
</form>

<?php if (!empty($resultados)): ?>
    <h3>Resultados:</h3>
    <?php foreach ($resultados as $r): ?>
        <div class="resultado">
            <b><?php echo $r['nombre']; ?></b><br>
            Grado: <?php echo $r['grado']; ?><br>
            ID: <?php echo $r['id']; ?><br>
            <a href="?id=<?php echo $r['id']; ?>">Ver perfil</a>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php if ($detalle): ?>
<div class="card">
    <h2><?php echo $detalle['nombre']; ?></h2>

    <?php if ($detalle['foto']): ?>
        <img src="<?php echo $detalle['foto']; ?>" class="foto">
    <?php endif; ?>

    <div class="grid">
        <div><b>Identidad:</b> <?php echo $detalle['identidad']; ?></div>
        <div><b>Grado:</b> <?php echo $detalle['grado']; ?></div>
        <div><b>Edad:</b> <?php echo $detalle['edad']; ?></div>
        <div><b>Género:</b> <?php echo $detalle['genero']; ?></div>
        <div><b>Correo:</b> <?php echo $detalle['mail']; ?></div>
        <div><b>Teléfono:</b> <?php echo $detalle['telefono']; ?></div>
        <div><b>Dirección:</b> <?php echo $detalle['direccion']; ?></div>
        <div><b>Barrio:</b> <?php echo $detalle['barrio']; ?></div>
        <div><b>EPS:</b> <?php echo $detalle['eps']; ?></div>
        <div><b>Sangre:</b> <?php echo $detalle['gsanguineo']; ?></div>
        <div><b>Acudiente:</b> <?php echo $detalle['acudiente']; ?></div>
        <div><b>Tel. Acudiente:</b> <?php echo $detalle['telacudiente']; ?></div>
        <div><b>Padre:</b> <?php echo $detalle['padre']; ?></div>
        <div><b>Madre:</b> <?php echo $detalle['madre']; ?></div>
        <div><b>Observaciones:</b> <?php echo $detalle['observaciones']; ?></div>
    </div>
</div>
<?php endif; ?>

</div>

</body>
</html>
