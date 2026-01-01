<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      min-height: 100vh;
      background-color: #f4f6f9;
    }
    /* Sidebar */
    .sidebar {
      width: 250px;
      height: 100vh;
      position: fixed;
      top: 0;
      left: 0;
      background: linear-gradient(135deg, #6a11cb, #2575fc);
      color: white;
      padding-top: 1rem;
      transition: all 0.3s;
    }
    .sidebar h4 {
      text-align: center;
      margin-bottom: 2rem;
      font-weight: bold;
    }
    .sidebar a {
      color: white;
      text-decoration: none;
      display: block;
      padding: 10px 20px;
      border-radius: 10px;
      margin: 5px 10px;
      transition: background 0.3s;
    }
    .sidebar a:hover,
    .sidebar a.active {
      background-color: rgba(255,255,255,0.2);
    }

    /* Navbar */
    .navbar-custom {
      background-color: #ffffff;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    /* Main Content */
    .content {
      margin-left: 250px;
      padding: 2rem;
    }

    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .logout-btn {
      position: absolute;
      bottom: 20px;
      left: 20px;
      right: 20px;
      background-color: rgba(255, 255, 255, 0.2);
      border: none;
      color: white;
      border-radius: 10px;
      padding: 10px;
      text-align: center;
      transition: 0.3s;
    }
    .logout-btn:hover {
      background-color: rgba(255, 255, 255, 0.4);
    }

    @media (max-width: 768px) {
      .sidebar {
        width: 100%;
        height: auto;
        position: relative;
      }
      .content {
        margin-left: 0;
      }
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h4>Admin Panel</h4>
    <a href="#" class="active"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
    <a href="#"><i class="bi bi-people-fill me-2"></i> Pengguna</a>
    <a href="#"><i class="bi bi-folder-fill me-2"></i> Data</a>
    <a href="#"><i class="bi bi-gear-fill me-2"></i> Pengaturan</a>
    <a href="#"><i class="bi bi-info-circle-fill me-2"></i> Tentang</a>

    <form action="{{ route('admin.logout') }}" method="POST">
      @csrf
      <button type="submit" class="logout-btn"><i class="bi bi-box-arrow-right me-2"></i> Keluar</button>
    </form>
  </div>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container-fluid">
      <span class="navbar-brand fw-bold">Selamat Datang, Admin 👋</span>
      <div class="d-flex align-items-center">
        <i class="bi bi-bell me-3 fs-5"></i>
        <img src="https://i.pravatar.cc/40" alt="Avatar" class="rounded-circle">
      </div>
    </div>
  </nav>

  <!-- Main Content -->
  <div class="content">
    <h2 class="fw-bold mb-4">Dashboard</h2>

    <div class="row g-4">
      <div class="col-md-4">
        <div class="card text-center p-3">
          <h5>Total Pengguna</h5>
          <h2 class="text-primary fw-bold">1,248</h2>
          <p class="text-muted">+5% dari minggu lalu</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card text-center p-3">
          <h5>Data Masuk</h5>
          <h2 class="text-success fw-bold">326</h2>
          <p class="text-muted">+12% aktivitas</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card text-center p-3">
          <h5>Notifikasi</h5>
          <h2 class="text-danger fw-bold">18</h2>
          <p class="text-muted">Perlu ditinjau</p>
        </div>
      </div>
    </div>

    <div class="mt-5">
      <div class="card p-4">
        <h5 class="fw-bold mb-3">Aktivitas Terbaru</h5>
        <table class="table table-hover align-middle">
          <thead>
            <tr>
              <th>#</th>
              <th>Nama</th>
              <th>Kegiatan</th>
              <th>Waktu</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>1</td>
              <td>Rizky Saputra</td>
              <td>Menambahkan Data Baru</td>
              <td>10 Okt 2025</td>
              <td><span class="badge bg-success">Selesai</span></td>
            </tr>
            <tr>
              <td>2</td>
              <td>Nadia Lestari</td>
              <td>Menghapus User</td>
              <td>09 Okt 2025</td>
              <td><span class="badge bg-danger">Dibatalkan</span></td>
            </tr>
            <tr>
              <td>3</td>
              <td>Ahmad Fauzi</td>
              <td>Memperbarui Profil</td>
              <td>08 Okt 2025</td>
              <td><span class="badge bg-warning text-dark">Proses</span></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>