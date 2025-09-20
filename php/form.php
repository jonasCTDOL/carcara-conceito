<?php
$host = 'db';
$port = '5432';
$dbname = 'mydatabase';
$user = 'user';
$password = 'password';

try {
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";
    $pdo = new PDO($dsn, $user, $password, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $e) {
    die("Erro de conexão: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $telefone = $_POST['telefone'] ?? '';
    $observacao = $_POST['observacao'] ?? '';
    $latitude = $_POST['latitude'] ?? null;
    $longitude = $_POST['longitude'] ?? null;
    $imagem_path = null;

    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/';
        $file_name = uniqid() . '_' . basename($_FILES['imagem']['name']);
        $target_path = $upload_dir . $file_name;

        if (move_uploaded_file($_FILES['imagem']['tmp_name'], $target_path)) {
            $imagem_path = $target_path;
        }
    }

    if ($latitude && $longitude) {
        $stmt = $pdo->prepare("
            INSERT INTO relatos (nome, telefone, observacao, localizacao, imagem_path)
            VALUES (?, ?, ?, ST_SetSRID(ST_MakePoint(?, ?), 4326), ?)
        ");
        $stmt->execute([$nome, $telefone, $observacao, $longitude, $latitude, $imagem_path]);
        echo "<script>alert('Dados registrados com sucesso!'); window.location.href = 'form.php';</script>";
        exit;
    } else {
        echo "<script>alert('Por favor, obtenha a localização GPS.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Registro de Ocorrências</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        form { max-width: 600px; margin: auto; }
        input, textarea { width: 100%; padding: 8px; margin-bottom: 10px; }
        .gps-info { display: flex; gap: 10px; margin-bottom: 10px; }
        .gps-info input { flex: 1; }
    </style>
</head>
<body>
    <h1>Registrar nova ocorrência</h1>
    <form action="form.php" method="POST" enctype="multipart/form-data">
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" required>

        <label for="telefone">Telefone:</label>
        <input type="text" id="telefone" name="telefone">

        <label for="observacao">Observação:</label>
        <textarea id="observacao" name="observacao"></textarea>

        <label>Localização GPS:</label>
        <div class="gps-info">
            <input type="text" id="latitude" name="latitude" placeholder="Latitude" required readonly>
            <input type="text" id="longitude" name="longitude" placeholder="Longitude" required readonly>
        </div>
        <button type="button" id="get-location">Obter Coordenadas GPS</button>

        <label for="imagem">Anexar Imagem:</label>
        <input type="file" id="imagem" name="imagem" accept="image/*">

        <button type="submit">Registrar</button>
    </form>

    <script>
        document.getElementById('get-location').addEventListener('click', function() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    document.getElementById('latitude').value = position.coords.latitude;
                    document.getElementById('longitude').value = position.coords.longitude;
                }, function(error) {
                    alert('Erro ao obter a localização: ' + error.message);
                });
            } else {
                alert('Geolocalização não é suportada por este navegador.');
            }
        });
    </script>
</body>
</html>
