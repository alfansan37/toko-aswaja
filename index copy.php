<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Aswaja - Sistem Manajemen Stok & Penjualan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2a9d8f;
            --secondary: #264653;
            --accent: #e9c46a;
            --light: #f8f9fa;
            --dark: #343a40;
            --success: #28a745;
            --danger: #dc3545;
            --warning: #ffc107;
            --info: #17a2b8;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #f5f7f9;
            color: var(--dark);
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background: var(--secondary);
            color: white;
            transition: all 0.3s ease;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar-header {
            padding: 20px;
            background: var(--primary);
            text-align: center;
        }

        .sidebar-header h3 {
            font-weight: 600;
            font-size: 1.5rem;
        }

        .sidebar-menu {
            padding: 10px 0;
        }

        .sidebar-menu ul {
            list-style: none;
            padding: 0;
        }

        .sidebar-menu li {
            padding: 0;
            margin: 5px 0;
        }

        .sidebar-menu a {
            color: #fff;
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 12px 20px;
            transition: all 0.3s;
        }

        .sidebar-menu a:hover, .sidebar-menu a.active {
            background: rgba(255, 255, 255, 0.1);
            border-left: 4px solid var(--accent);
        }

        .sidebar-menu i {
            margin-right: 10px;
            font-size: 18px;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* Header */
        .header {
            background: white;
            padding: 15px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .toggle-sidebar {
            font-size: 20px;
            cursor: pointer;
            color: var(--dark);
        }

        .search-box {
            display: flex;
            align-items: center;
            background: #f5f7f9;
            border-radius: 20px;
            padding: 5px 15px;
            width: 300px;
        }

        .search-box input {
            border: none;
            background: transparent;
            padding: 8px;
            width: 100%;
            outline: none;
        }

        .user-info {
            display: flex;
            align-items: center;
        }

        .user-info img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 10px;
            object-fit: cover;
        }

        /* Content */
        .content {
            padding: 25px;
            flex: 1;
            overflow-y: auto;
        }

        .page-title {
            margin-bottom: 20px;
            color: var(--secondary);
        }

        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card-icon {
            width: 50px;
            height: 50px;
            background: var(--primary);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            color: white;
            font-size: 20px;
        }

        .card h3 {
            font-size: 24px;
            margin-bottom: 5px;
        }

        .card p {
            color: #6c757d;
            font-size: 14px;
        }

        /* Table */
        .table-container {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th, table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #e9ecef;
        }

        table th {
            background-color: #f8f9fa;
            color: var(--secondary);
            font-weight: 600;
        }

        table tr:hover {
            background-color: #f8f9fa;
        }

        /* Buttons */
        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: #23867b;
        }

        .btn-success {
            background: var(--success);
            color: white;
        }

        .btn-danger {
            background: var(--danger);
            color: white;
        }

        .btn-warning {
            background: var(--warning);
            color: var(--dark);
        }

        /* Forms */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            font-size: 14px;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(42, 157, 143, 0.2);
        }

        /* Charts */
        .chart-container {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }

        .chart-title {
            margin-bottom: 15px;
            color: var(--secondary);
        }

        /* Responsive */
        @media (max-width: 992px) {
            .sidebar {
                width: 70px;
            }
            .sidebar .menu-text {
                display: none;
            }
            .main-content {
                margin-left: 70px;
            }
            .sidebar-header h3 {
                display: none;
            }
        }

        @media (max-width: 768px) {
            .dashboard-cards {
                grid-template-columns: 1fr;
            }
            .search-box {
                width: 200px;
            }
        }

        /* Badges */
        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .badge-success {
            background: #e8f5e9;
            color: var(--success);
        }

        .badge-warning {
            background: #fff8e1;
            color: var(--warning);
        }

        .badge-danger {
            background: #ffebee;
            color: var(--danger);
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h3><i class="fas fa-store"></i> Toko Aswaja</h3>
        </div>
        <div class="sidebar-menu">
            <ul>
                <li><a href="#" class="active"><i class="fas fa-home"></i> <span class="menu-text">Dashboard</span></a></li>
                <li><a href="#"><i class="fas fa-boxes"></i> <span class="menu-text">Stok Barang</span></a></li>
                <li><a href="#"><i class="fas fa-shopping-cart"></i> <span class="menu-text">Penjualan</span></a></li>
                <li><a href="#"><i class="fas fa-file-invoice"></i> <span class="menu-text">Transaksi</span></a></li>
                <li><a href="#"><i class="fas fa-users"></i> <span class="menu-text">Pelanggan</span></a></li>
                <li><a href="#"><i class="fas fa-chart-bar"></i> <span class="menu-text">Laporan</span></a></li>
                <li><a href="#"><i class="fas fa-cog"></i> <span class="menu-text">Pengaturan</span></a></li>
                <li><a href="#"><i class="fas fa-sign-out-alt"></i> <span class="menu-text">Keluar</span></a></li>
            </ul>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <div class="header">
            <div class="toggle-sidebar">
                <i class="fas fa-bars"></i>
            </div>
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Cari...">
            </div>
            <div class="user-info">
                <img src="https://ui-avatars.com/api/?name=Admin+Aswaja&background=2a9d8f&color=fff" alt="User">
                <span>Admin Aswaja</span>
            </div>
        </div>

        <!-- Content -->
        <div class="content">
            <h2 class="page-title">Dashboard</h2>

            <!-- Dashboard Cards -->
            <div class="dashboard-cards">
                <div class="card">
                    <div class="card-icon">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <h3>245</h3>
                    <p>Total Produk</p>
                </div>
                <div class="card">
                    <div class="card-icon" style="background: #e9c46a;">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <h3>128</h3>
                    <p>Penjualan Hari Ini</p>
                </div>
                <div class="card">
                    <div class="card-icon" style="background: #f4a261;">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <h3>Rp 5.240.000</h3>
                    <p>Pendapatan Bulan Ini</p>
                </div>
                <div class="card">
                    <div class="card-icon" style="background: #e76f51;">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <h3>12</h3>
                    <p>Produk Hampir Habis</p>
                </div>
            </div>

            <!-- Grafik Penjualan -->
            <div class="chart-container">
                <h3 class="chart-title">Grafik Penjualan 7 Hari Terakhir</h3>
                <canvas id="salesChart" height="100"></canvas>
            </div>

            <!-- Produk Terbaru -->
            <div class="table-container">
                <h3 class="chart-title">Produk Terbaru</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Kode Produk</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>PRD-001</td>
                            <td>Sarung Atlas</td>
                            <td>Sarung</td>
                            <td>45</td>
                            <td>Rp 120.000</td>
                            <td><span class="badge badge-success">Tersedia</span></td>
                            <td>
                                <button class="btn btn-primary"><i class="fas fa-edit"></i></button>
                                <button class="btn btn-danger"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td>PRD-002</td>
                            <td>Baju Koko Dewasa</td>
                            <td>Baju Koko</td>
                            <td>32</td>
                            <td>Rp 185.000</td>
                            <td><span class="badge badge-success">Tersedia</span></td>
                            <td>
                                <button class="btn btn-primary"><i class="fas fa-edit"></i></button>
                                <button class="btn btn-danger"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td>PRD-003</td>
                            <td>Peci Supreme</td>
                            <td>Peci</td>
                            <td>12</td>
                            <td>Rp 85.000</td>
                            <td><span class="badge badge-warning">Terbatas</span></td>
                            <td>
                                <button class="btn btn-primary"><i class="fas fa-edit"></i></button>
                                <button class="btn btn-danger"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td>PRD-004</td>
                            <td>Kitab Safinatun Najah</td>
                            <td>Kitab</td>
                            <td>8</td>
                            <td>Rp 45.000</td>
                            <td><span class="badge badge-danger">Hampir Habis</span></td>
                            <td>
                                <button class="btn btn-primary"><i class="fas fa-edit"></i></button>
                                <button class="btn btn-danger"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td>PRD-005</td>
                            <td>Tasbih Kayu</td>
                            <td>Aksesoris</td>
                            <td>24</td>
                            <td>Rp 35.000</td>
                            <td><span class="badge badge-success">Tersedia</span></td>
                            <td>
                                <button class="btn btn-primary"><i class="fas fa-edit"></i></button>
                                <button class="btn btn-danger"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Transaksi Terbaru -->
            <div class="table-container">
                <h3 class="chart-title">Transaksi Terbaru</h3>
                <table>
                    <thead>
                        <tr>
                            <th>No. Transaksi</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>TRX-2023-0891</td>
                            <td>12 Nov 2023</td>
                            <td>Ahmad Farhan</td>
                            <td>3</td>
                            <td>Rp 420.000</td>
                            <td><span class="badge badge-success">Selesai</span></td>
                        </tr>
                        <tr>
                            <td>TRX-2023-0890</td>
                            <td>12 Nov 2023</td>
                            <td>Budi Santoso</td>
                            <td>2</td>
                            <td>Rp 230.000</td>
                            <td><span class="badge badge-success">Selesai</span></td>
                        </tr>
                        <tr>
                            <td>TRX-2023-0889</td>
                            <td>11 Nov 2023</td>
                            <td>Siti Aminah</td>
                            <td>5</td>
                            <td>Rp 650.000</td>
                            <td><span class="badge badge-success">Selesai</span></td>
                        </tr>
                        <tr>
                            <td>TRX-2023-0888</td>
                            <td>11 Nov 2023</td>
                            <td>Rina Wijaya</td>
                            <td>1</td>
                            <td>Rp 85.000</td>
                            <td><span class="badge badge-warning">Pending</span></td>
                        </tr>
                        <tr>
                            <td>TRX-2023-0887</td>
                            <td>10 Nov 2023</td>
                            <td>Dewi Kusuma</td>
                            <td>4</td>
                            <td>Rp 520.000</td>
                            <td><span class="badge badge-success">Selesai</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Toggle Sidebar
        document.querySelector('.toggle-sidebar').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('collapsed');
        });

        // Sales Chart
        const ctx = document.getElementById('salesChart').getContext('2d');
        const salesChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['5 Hari Lalu', '4 Hari Lalu', '3 Hari Lalu', '2 Hari Lalu', 'Kemarin', 'Hari Ini'],
                datasets: [{
                    label: 'Penjualan (Rp)',
                    data: [1200000, 1900000, 1500000, 2100000, 1800000, 2240000],
                    backgroundColor: 'rgba(42, 157, 143, 0.2)',
                    borderColor: 'rgba(42, 157, 143, 1)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>