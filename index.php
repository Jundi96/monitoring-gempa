<?php
$conn = mysqli_connect("localhost", "root", "", "db_gempa");

if (!$conn) {
    die("Koneksi database gagal");
}

$data = mysqli_query($conn, "SELECT * FROM data_gempa ORDER BY id DESC LIMIT 20");
$latest = mysqli_query($conn, "SELECT * FROM data_gempa ORDER BY id DESC LIMIT 1");

$rowLatest = mysqli_fetch_assoc($latest);

if (!$rowLatest) {
    $rowLatest = [
        'id' => 0,
        'status' => 'NORMAL',
        'total' => 0,
        'ax' => 0,
        'ay' => 0,
        'az' => 0
    ];
}

$currentID = $rowLatest['id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Monitoring Gempa</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg,#0f2027,#203a43,#2c5364);
    color: white;
    text-align: center;
    margin:0;
}

/* HEADER LOGO */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 30px;
}

.header img {
    height: 70px;
}

/* CARD */
.card {
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(10px);
    padding: 25px;
    margin: 20px auto;
    border-radius: 20px;
    width: 85%;
    box-shadow: 0 0 30px rgba(0,0,0,0.5);
}

.normal { color: #00ff88; animation: pulseNormal 2s infinite; }
.siaga { color: yellow; animation: pulseSiaga 1.5s infinite; }
.gempa { color: red; animation: pulseGempa 1s infinite; }

@keyframes pulseGempa {
    0% { text-shadow:0 0 5px red; }
    50% { text-shadow:0 0 25px red; }
    100% { text-shadow:0 0 5px red; }
}

@keyframes pulseSiaga {
    0% { text-shadow:0 0 5px yellow; }
    50% { text-shadow:0 0 20px yellow; }
    100% { text-shadow:0 0 5px yellow; }
}

@keyframes pulseNormal {
    0% { text-shadow:0 0 5px #00ff88; }
    50% { text-shadow:0 0 15px #00ff88; }
    100% { text-shadow:0 0 5px #00ff88; }
}

/* TOTAL SUMBU */
.sumbu-container {
    display: flex;
    justify-content: space-around;
    flex-wrap: wrap;
    margin-top: 15px;
}

.sumbu-box {
    background: rgba(0,0,0,0.4);
    padding: 15px 25px;
    border-radius: 15px;
    margin: 10px;
    min-width: 150px;
}

button {
    padding: 10px 20px;
    border: none;
    border-radius: 10px;
    background: #00c6ff;
    color: white;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background: #0072ff;
    transform: scale(1.05);
}

canvas {
    max-height: 400px;
}
</style>
</head>

<body>

<div class="header">
    <img src="logo_unpam1.png" alt="Logo UNPAM">
    <img src="logo_teknik.png" alt="Logo Teknik Elektro">
</div>

<h1>🌍 Dashboard Monitoring Pendeteksi Gempa Bumi</h1>

<div class="card">
    <h2>Status Terakhir</h2>
    <h1 class="<?php echo strtolower($rowLatest['status']); ?>">
        <?php echo $rowLatest['status']; ?>
    </h1>
    <h3>Total Akselerasi: <?php echo $rowLatest['total']; ?> m/s²</h3>

    <div class="sumbu-container">
        <div class="sumbu-box">
            <h3>Sumbu X</h3>
            <h2><?php echo $rowLatest['ax']; ?></h2>
        </div>
        <div class="sumbu-box">
            <h3>Sumbu Y</h3>
            <h2><?php echo $rowLatest['ay']; ?></h2>
        </div>
        <div class="sumbu-box">
            <h3>Sumbu Z</h3>
            <h2><?php echo $rowLatest['az']; ?></h2>
        </div>
    </div>
</div>

<div class="card">
    <canvas id="chart"></canvas>
    <br><br>
    <button onclick="downloadChart()">📥 Download Grafik</button>
</div>

<script>
let lastID = <?php echo $currentID; ?>;

function cekPerubahanStatus() {
    fetch("cek_status.php")
    .then(response => response.json())
    .then(data => {
        if (data.id != lastID) {
            location.reload();
        }
    });
}
setInterval(cekPerubahanStatus, 2000);

// DATA CHART
let labels = [];
let dataX = [];
let dataY = [];
let dataZ = [];

<?php
mysqli_data_seek($data, 0);
while($row = mysqli_fetch_assoc($data)){
    echo "labels.push('".$row['waktu']."');";
    echo "dataX.push(".$row['ax'].");";
    echo "dataY.push(".$row['ay'].");";
    echo "dataZ.push(".$row['az'].");";
}
?>

const ctx = document.getElementById('chart').getContext('2d');

const myChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: labels.reverse(),
        datasets: [
            { label: 'Sumbu X', data: dataX.reverse(), borderColor: '#ff4d4d', tension:0.4 },
            { label: 'Sumbu Y', data: dataY.reverse(), borderColor: '#00ffcc', tension:0.4 },
            { label: 'Sumbu Z', data: dataZ.reverse(), borderColor: '#3399ff', tension:0.4 }
        ]
    },
    options: {
        responsive: true,
        scales: {
           y: {
    min: -20,
    max: 25,
    ticks: {
        stepSize: 5,
        color: 'white'
    },
    grid: {
        color: 'rgba(255,255,255,0.1)'
    }
},
            x: {
                ticks: { color: 'white' },
                grid: { color: 'rgba(255,255,255,0.05)' }
            }
        },
        plugins: {
            legend: {
                labels: { color: 'white' }
            }
        }
    }
});

function downloadChart() {
    const link = document.createElement('a');
    link.download = 'grafik_gempa.png';
    link.href = document.getElementById('chart').toDataURL('image/png');
    link.click();
}
</script>

</body>
</html>
