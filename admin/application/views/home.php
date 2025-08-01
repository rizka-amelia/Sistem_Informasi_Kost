<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard Admin Kost</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Prociono&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Prociono', serif;
    }

    .stats-card {
      background: #5E0B15;
      border-radius: 15px;
      padding: 25px;
      color: white;
      margin-bottom: 20px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      text-align: center;
    }

    /* khusus 4 card di atas */
    .stats-card.top-card {
      width: 216px;
      height: 179px;
      border-radius: 30px;
    }

    .stats-card h3 {
      color: white !important;
      font-family: 'Prociono', serif;
      font-size: 20px;
      font-weight: bold;
      margin-bottom: 5px;
    }

    .stats-card p {
      font-size: 20px;
      margin-bottom: 5px;
      font-family: 'Prociono', serif;
    }

    .chart-container {
      background: white;
      border-radius: 15px;
      padding: 30px;
      margin-bottom: 30px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .content-wrapper {
      padding: 20px;
      font-family: 'Prociono', serif;
    }

    .row {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      margin-bottom: 20px;
    }

    .col-md-3,
    .col-md-4,
    .col-md-6 {
      flex: 1;
      min-width: 220px;
    }

    @media (max-width: 768px) {
      .row {
        flex-direction: column;
        align-items: center;
      }
    }
  </style>
  <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
</head>

<body>
  <div class="content-wrapper">
    <h2 style="margin-bottom:30px;">Dashboard Admin Kost</h2>
    <div class="row">
      <div class="col-md-3">
        <div class="stats-card top-card">
          <h3><?= $total_kamar ?? 0 ?></h3>
          <p>Total Kamar</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stats-card top-card">
          <h3><?= $kamar_kosong ?? 0 ?></h3>
          <p>Kamar Kosong</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stats-card top-card">
          <h3><?= $kamar_terisi ?? 0 ?></h3>
          <p>Kamar Terisi</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stats-card top-card">
          <h3><?= $jumlah_penghuni ?? 0 ?></h3>
          <p>Jumlah Penghuni</p>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-6">
        <div class="stats-card" style="background:#5DB569;">
          <h3>Rp <?= number_format($pemasukan_bulan_ini ?? 0, 0, ',', '.') ?></h3>
          <p>Pemasukan Bulan Ini</p>
        </div>
      </div>
      <div class="col-md-6">
        <div class="stats-card" style="background:#E6142E;">
          <h3><?= $belum_verifikasi ?? 0 ?></h3>
          <p>Pembayaran Belum Diverifikasi</p>
        </div>
      </div>
    </div>
  </div>

  <script>
    var incomeOptions = {
      series: [{
        name: 'Pemasukan',
        data: <?= json_encode($grafik_pemasukan ?? array_fill(0,12,0)) ?>
      }],
      chart: {
        type: 'bar',
        height: 350,
        toolbar: { show: false }
      },
      plotOptions: {
        bar: {
          horizontal: false,
          columnWidth: '55%',
          endingShape: 'rounded'
        },
      },
      dataLabels: { enabled: false },
      stroke: { show: true, width: 2, colors: ['transparent'] },
      xaxis: {
        categories: ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'],
        labels: { style: { fontSize: '12px' } }
      },
      yaxis: {
        title: { text: 'Total Pemasukan' },
        labels: {
          formatter: function (val) {
            return "Rp " + val.toLocaleString('id-ID');
          }
        }
      },
      fill: { colors: ['#4CAF50'] },
      tooltip: {
        y: {
          formatter: function (val) {
            return "Rp " + val.toLocaleString('id-ID');
          }
        }
      },
      grid: { show: true, borderColor: '#e0e0e0', strokeDashArray: 5 }
    };
    var incomeChart = new ApexCharts(document.querySelector("#income-chart"), incomeOptions);
    incomeChart.render();
  </script>
</body>
</html>
