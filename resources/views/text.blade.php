<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Grafik Pendidikan</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <h2>Distribusi Pendidikan Penduduk</h2>
  <div style="width: 900px; height: 500px;">
    <canvas id="educationChart"></canvas>
  </div>

  <script>
    const ctx = document.getElementById('educationChart').getContext('2d');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: [
          'Tidak/Belum Sekolah',
          'Belum Tamat SD/Sederajat',
          'Tamat SD/Sederajat',
          'SLTP/Sederajat',
          'SLTA/Sederajat',
          'Diploma I/II',
          'Diploma III/Sarjana Muda',
          'Diploma IV/Strata I',
          'Strata II',
          'Strata III'
        ],
        datasets: [{
          label: 'Jumlah',
          data: [655, 305, 953, 443, 470, 8, 25, 85, 7, 0],
          backgroundColor: 'rgba(54, 92, 168, 0.9)'
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          title: {
            display: true,
            text: 'Distribusi Penduduk Berdasarkan Pendidikan',
            font: { size: 18 }
          },
          tooltip: {
            callbacks: {
              label: function(context) {
                return context.raw + ' orang';
              }
            }
          },
          datalabels: {
            anchor: 'end',
            align: 'top',
            formatter: function(value) {
              return value;
            }
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            title: {
              display: true,
              text: 'Jumlah Penduduk'
            }
          },
          x: {
            title: {
              display: true,
              text: 'Tingkat Pendidikan'
            }
          }
        }
      }
    });
  </script>
</body>
</html>

