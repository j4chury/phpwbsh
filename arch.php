<?php
session_start();

$servername = "localhost";
$username = "platafor_elkin";
$password = "Dragonete4356";
$dbname = "platafor_cea";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// ================= LOGIN SIMPLE =================
if (isset($_POST['login'])) {
    if ($_POST['user'] === 'admin' && $_POST['pass'] === 'admin123') {
        $_SESSION['login'] = true;
    } else {
        $error = "Credenciales incorrectas";
    }
}

if (!isset($_SESSION['login'])) {
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Login</title>
        <style>
            body {background:#0f172a;color:white;font-family:Arial;text-align:center;margin-top:100px}
            input{padding:10px;margin:5px;border-radius:5px;border:none}
            button{padding:10px;background:#3b82f6;color:white;border:none;border-radius:5px}
        </style>
    </head>
    <body>
        <h2>🔐 Acceso al Sistema</h2>
        <form method="POST">
            <input name="user" placeholder="Usuario"><br>
            <input name="pass" type="password" placeholder="Contraseña"><br>
            <button name="login">Ingresar</button>
        </form>
        <?php if(isset($error)) echo $error; ?>
    </body>
    </html>
    <?php
    exit;
}

// ================= BÚSQUEDA INTELIGENTE =================
$busqueda = $_GET['buscar'] ?? "";
$resultados = [];

if ($busqueda) {
    $stmt = $conn->prepare("SELECT id, nombre, grado, identidad FROM estudiante WHERE nombre LIKE ? OR identidad LIKE ? LIMIT 50");
    $like = "%$busqueda%";
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $res = $stmt->get_result();

    while ($row = $res->fetch_assoc()) {
        $resultados[] = $row;
    }
}

// ================= PERFIL =================
$detalle = null;
if (isset($_GET['id'])) {
    $stmt = $conn->prepare("SELECT * FROM estudiante WHERE id = ?");
    $stmt->bind_param("i", $_GET['id']);
    $stmt->execute();
    $detalle = $stmt->get_result()->fetch_assoc();
}

// ================= HTML =================
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Sistema Inteligente</title>
<style>
body{font-family:Arial;background:#0f172a;color:white;margin:0}
header{background:#1e293b;padding:15px;text-align:center;font-size:22px}
.container{padding:20px}
input{padding:10px;border-radius:5px;border:none;width:300px}
button{padding:10px;background:#3b82f6;color:white;border:none;border-radius:5px}
.card{background:#1e293b;padding:15px;border-radius:10px;margin-top:10px}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:10px}
.tag{background:#334155;padding:5px;border-radius:5px;display:inline-block;margin:2px}
.alert{background:#7f1d1d;padding:10px;border-radius:5px}
</style>
</head>
<body>

<header>🧠 Sistema Inteligente de Estudiantes</header>

<div class="container">

<form>
<input name="buscar" placeholder="Buscar por nombre, identidad..." value="<?php echo $busqueda; ?>">
<button>Buscar</button>
</form>

<?php foreach ($resultados as $r): ?>
<div class="card">
<b><?php echo $r['nombre']; ?></b><br>
Grado: <?php echo $r['grado']; ?><br>
Identidad: <?php echo $r['identidad']; ?><br>
<a href="?id=<?php echo $r['id']; ?>">Ver perfil</a>
</div>
<?php endforeach; ?>

<?php if ($detalle): ?>
<div class="card">
<h2><?php echo $detalle['nombre']; ?></h2>

<div class="grid">
<div><b>Edad:</b> <?php echo $detalle['edad']; ?></div>
<div><b>Género:</b> <?php echo $detalle['genero']; ?></div>
<div><b>Dirección:</b> <?php echo $detalle['direccion']; ?></div>
<div><b>Barrio:</b> <?php echo $detalle['barrio']; ?></div>
<div><b>Teléfono:</b> <?php echo $detalle['telefono']; ?></div>
<div><b>EPS:</b> <?php echo $detalle['eps']; ?></div>
</div>

<h3>👪 Familia</h3>
<div class="grid">
<div><b>Padre:</b> <?php echo $detalle['padre']; ?></div>
<div><b>Madre:</b> <?php echo $detalle['madre']; ?></div>
<div><b>Acudiente:</b> <?php echo $detalle['acudiente']; ?></div>
</div>

<h3>⚠️ Riesgos / Observaciones</h3>
<?php if ($detalle['enfermedades'] || $detalle['observaciones']): ?>
<div class="alert">
<?php echo $detalle['enfermedades']; ?> <br>
<?php echo $detalle['observaciones']; ?>
</div>
<?php else: ?>
<div class="tag">Sin alertas</div>
<?php endif; ?>

<h3>📊 Perfil Inteligente</h3>
<?php
// Mini análisis tipo "inteligencia"
$riesgo = 0;
if ($detalle['enfermedades']) $riesgo++;
if ($detalle['enfactual']) $riesgo++;
if ($detalle['observaciones']) $riesgo++;

if ($riesgo >= 2) echo '<div class="alert">ALERTA: Estudiante con múltiples factores</div>';
elseif ($riesgo == 1) echo '<div class="tag">Riesgo medio</div>';
else echo '<div class="tag">Riesgo bajo</div>';
?>

</div>
<?php endif; ?>

</div>

</body>
</html>
