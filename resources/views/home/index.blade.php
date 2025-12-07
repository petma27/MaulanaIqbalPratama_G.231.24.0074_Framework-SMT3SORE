<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard Data Mahasiswa</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">.: SIMA :.</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" 
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="{{ route('home.index') }}">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ Request::is('progdi*') ? 'active' : '' }}" href="{{ route('progdi.index') }}">Data Progdi</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ Request::is('pribadi*') ? 'active' : '' }}" href="{{ route('pribadi.index') }}">Data Pribadi</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ Request::is('mahasiswa*') ? 'active' : '' }}" href="{{ route('mahasiswa.index') }}">Data Mahasiswa</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <h2>Dashboard Data Mahasiswa</h2>
    <hr>

    <div class="card shadow-sm p-3 mb-4">
        <canvas id="mahasiswaChart" width="400" height="200"></canvas>
    </div>

    <script>
        const ctx = document.getElementById('mahasiswaChart').getContext('2d');
        const mahasiswaChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($data['labels']) !!},
                datasets: [{
                    label: 'Jumlah Mahasiswa',
                    data: {!! json_encode($data['data']) !!},
                    backgroundColor: ['#36A2EB', '#FF6384'],
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: true },
                    title: { display: true, text: 'Statistik Mahasiswa' }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        precision:0
                    }
                }
            }
        });
    </script>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
