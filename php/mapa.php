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

$stmt = $pdo->query("
    SELECT
        nome,
        observacao,
        ST_X(localizacao) AS longitude,
        ST_Y(localizacao) AS latitude,
        imagem_path
    FROM relatos
    ORDER BY data_registro DESC
");
$relatos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Visualizar Ocorrências no Mapa</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>
        body { font-family: sans-serif; padding: 0; margin: 0; }
        #map { height: 100vh; width: 100%; }
    </style>
</head>
<body>
    <div id="map"></div>

    <script>
        var map = L.map('map').setView([-15.7801, -47.9292], 4);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        var relatos = <?php echo json_encode($relatos); ?>;

        relatos.forEach(function(relato) {
            var lat = relato.latitude;
            var lon = relato.longitude;
            var popupContent = `
                <b>${relato.nome}</b><br>
                <b>Observação:</b> ${relato.observacao}<br>
            `;
            if (relato.imagem_path) {
                popupContent += `<img src="${relato.imagem_path}" style="max-width: 100px; height: auto;">`;
            }

            L.marker([lat, lon]).addTo(map)
                .bindPopup(popupContent);
        });
    </script>
</body>
</html>
