<?php
session_start();

// ================= CONFIG =================
$servername = "localhost";
$username = "platafor_elkin";
$password = "Dragonete4356";
$dbname = "platafor_cea";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Error: " . $conn->connect_error);

// ================= LOGIN =================
if (isset($_POST['login'])) {
    if ($_POST['user'] === 'admin' && $_POST['pass'] === 'admin123') {
        $_SESSION['login'] = true;
    } else {
        $error = "Acceso denegado";
    }
}

if (!isset($_SESSION['login'])) {
?>
<html><head><style>
body{background:#000;color:#fff;font-family:Arial;text-align:center;margin-top:100px}
input,button{padding:10px;margin:5px;border:none;border-radius:5px}
button{background:#222;color:#fff}
</style></head>
<body>
<h2>Acceso</h2>
<form method="POST">
<input name="user" placeholder="usuario"><br>
<input name="pass" type="password" placeholder="password"><br>
<button name="login">Entrar</button>
</form>
<?php if(isset($error)) echo $error; ?>
</body></html>
<?php exit; }

// ================= FUNCIONES =================
function promedioNotas($row) {
    $total = 0; $count = 0;
    for ($i=1; $i<=29; $i++) {
        for ($j=1; $j<=4; $j++) {
            $campo = "m{$i}d{$j}";
            if (isset($row[$campo]) && $row[$campo] > 0) {
                $total += $row[$campo];
                $count++;
            }
        }
    }
    return $count ? round($total/$count,2) : 0;
}

function contarFallas($row) {
    $meses = ['enet','febt','mart','abrt','mayt','junt','jult','agot','sept','octt','novt','dict'];
    $total = 0;
    foreach ($meses as $m) if(isset($row[$m])) $total += (int)$row[$m];
    return $total;
}

function riesgo($prom, $inasistencias, $fallas, $obs) {
    $r = 0;
    if ($prom < 3) $r += 2;
    if ($inasistencias > 5) $r += 2;
    if ($fallas > 10) $r += 2;
    if ($obs) $r += 1;

    if ($r >= 5) return ['ALTO','red'];
    if ($r >= 3) return ['MEDIO','orange'];
    return ['BAJO','green'];
}

// ================= BUSQUEDA =================
$busqueda = $_GET['buscar'] ?? '';
$resultados = [];

if ($busqueda) {
    $stmt = $conn->prepare("SELECT id,nombre,grado,identidad FROM estudiante WHERE nombre LIKE ? OR identidad LIKE ? LIMIT 50");
    $like = "%$busqueda%";
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) $resultados[] = $row;
}

// ================= PERFIL =================
$detalle = null;
$prom = 0;
$inasistencias = 0;
$fallas = 0;

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $detalle = $conn->query("SELECT * FROM estudiante WHERE id = $id")->fetch_assoc();

    // NOTAS (por nombre)
    $notas = $conn->query("SELECT * FROM notas WHERE nombre = '".$detalle['nombre']."'")->fetch_assoc();
    if ($notas) $prom = promedioNotas($notas);

    // INASISTENCIAS
    $res = $conn->query("SELECT COUNT(*) as total FROM inasistencias WHERE nombre = '".$detalle['nombre']."'");
    $inasistencias = $res->fetch_assoc()['total'];

    // FALLAS
    $falla = $conn->query("SELECT * FROM fallas WHERE nombre = '".$detalle['nombre']."'")->fetch_assoc();
    if ($falla) $fallas = contarFallas($falla);
}

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Sistema</title>
<style>
body{background:#000;color:#fff;font-family:Arial;margin:0}
header{background:#111;padding:15px;text-align:center;font-size:22px}
.container{padding:20px}
input{padding:10px;border-radius:5px;border:none;width:300px;background:#111;color:#fff}
button{padding:10px;background:#222;color:#fff;border:none;border-radius:5px}
.card{background:#111;padding:15px;border-radius:10px;margin-top:10px}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:10px}
.badge{padding:5px 10px;border-radius:5px;display:inline-block}
</style>
</head>
<body>
<header>Sistema de Inteligencia Escolar</header>

<div class="container">

<form>
<input name="buscar" placeholder="buscar estudiante" value="<?php echo $busqueda; ?>">
<button>Buscar</button>
</form>

<?php foreach($resultados as $r): ?>
<div class="card">
<b><?php echo $r['nombre']; ?></b><br>
<?php echo $r['grado']; ?><br>
<a href="?id=<?php echo $r['id']; ?>">ver</a>
</div>
<?php endforeach; ?>

<?php if($detalle): 
list($nivel,$color)=riesgo($prom,$inasistencias,$fallas,$detalle['observaciones']);
?>

<div class="card">
<h2><?php echo $detalle['nombre']; ?></h2>
<div class="badge" style="background:<?php echo $color ?>">
RIESGO: <?php echo $nivel ?>
</div>

<h3>Datos</h3>
<div class="grid">
<div>Edad: <?php echo $detalle['edad']; ?></div>
<div>Genero: <?php echo $detalle['genero']; ?></div>
<div>Direccion: <?php echo $detalle['direccion']; ?></div>
</div>

<h3>Academico</h3>
<div class="grid">
<div>Promedio: <?php echo $prom; ?></div>
</div>

<h3>Asistencia</h3>
<div class="grid">
<div>Inasistencias: <?php echo $inasistencias; ?></div>
<div>Fallas: <?php echo $fallas; ?></div>
</div>

<h3>Observaciones</h3>
<div class="card">
<?php echo $detalle['observaciones'] ?: 'Sin registros'; ?>
</div>

</div>
<?php endif; ?>

</div>
</body>
</html>
