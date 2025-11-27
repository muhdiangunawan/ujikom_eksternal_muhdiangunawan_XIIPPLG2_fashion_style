    @extends('layouts.master')
@section('content')
        <div class="content-wrapper" style="background: #ffffff; min-height: calc(100vh - 57px);">
    <div class="container-fluid pt-4">
        @php
          $totalBarang = \App\Models\Barang::count();
          $totalPelanggan = \App\Models\User::count();
          $totalTransaksi = \App\Models\Penjualan::count();
          $totalPendapatan = \App\Models\Penjualan::sum('total_harga');
          $transaksiHariIni = \App\Models\Penjualan::whereDate('tanggal_penjualan', today())->count();
          $pendapatanHariIni = \App\Models\Penjualan::whereDate('tanggal_penjualan', today())->sum('total_harga');
          $stokRendah = \App\Models\Barang::where('stok', '<=', 10)->count();
          $recent = \App\Models\Penjualan::latest('tanggal_penjualan')->take(5)->get();
          $pelangganAktif = \App\Models\User::withCount('penjualan')->orderBy('penjualan_count', 'desc')->take(5)->get();

        @endphp

        <!-- Header -->
        <div class="mb-4">
            <h2 class="mb-0" style="font-weight: 300; color: #000000;">
                <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
            </h2>
            <p class="text-muted mb-0" style="color: #666666;">Selamat datang, berikut ringkasan aktivitas toko Anda</p>
        </div>



        <!-- Stats and Transactions Row -->
        <div class="row">
            <!-- Stats Cards -->
            <div class="col-lg-12 mb-4">
                <div class="row">
                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="stat-card">
                            <div class="stat-icon" style="background: linear-gradient(135deg, #00aeff 0%, #002fff 100%);">
                                <i class="fas fa-box"></i>
                            </div>
                            <div class="stat-content">
                                <h3 class="stat-number">{{ $totalBarang }}</h3>
                                <p class="stat-label">Total Produk</p>
                                @if($stokRendah > 0)
                                    <small class="text-muted"><i class="fas fa-exclamation-circle"></i> {{ $stokRendah }} stok rendah</small>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="stat-card">
                            <div class="stat-icon" style="background: linear-gradient(135deg, #ffae00 0%, #ff7b00 100%);">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="stat-content">
                                <h3 class="stat-number">{{ $totalPelanggan }}</h3>
                                <p class="stat-label">Total Pelanggan</p>
                                <small class="text-muted">Pelanggan terdaftar</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="stat-card">
                            <div class="stat-icon" style="background: linear-gradient(135deg, #00ff00 0%, #2ba81f 100%);">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                            <div class="stat-content">
                                <h3 class="stat-number">{{ $totalTransaksi }}</h3>
                                <p class="stat-label">Total Transaksi</p>
                                <small class="text-muted"><i class="fas fa-calendar-day"></i> {{ $transaksiHariIni }} hari ini</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="stat-card">
                            <div class="stat-icon" style="background: linear-gradient(135deg, #eeff00 0%, #afac01 100%);">
                                <i class="fas fa-coins"></i>
                            </div>
                            <div class="stat-content">
                                <h3 class="stat-number">Rp{{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                                <p class="stat-label">Total Pendapatan</p>
                                <small class="text-muted"><i class="fas fa-arrow-up"></i> Rp{{ number_format($pendapatanHariIni, 0, ',', '.') }} hari ini</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Active Customers -->
            <div class="col-lg-8 mb-4">
                <div class="simple-card">
                    <div class="card-header-simple">
                        <h5 class="mb-0"><i class="fas fa-users mr-2"></i>Pelanggan</h5>
                    </div>
                    <div class="card-body-simple p-0">
                        @if($pelangganAktif->isEmpty())
                            <div class="p-4 text-center text-muted">
                                <i class="fas fa-user-friends fa-2x mb-2"></i>
                                <p class="mb-0">Belum ada pelanggan</p>
                            </div>
                        @else
                            <div class="customer-list">
                                @foreach($pelangganAktif as $pelanggan)
                                    @php
                                        $initials = strtoupper(substr($pelanggan->name, 0, 1));
                                        $colors = ['3498db', 'e74c3c', '2ecc71', 'f39c12', '9b59b6', '1abc9c', '34495e', 'e67e22'];
                                        $bgColor = $colors[array_rand($colors)];
                                    @endphp
                                    <div class="customer-card">
                                        <div class="customer-avatar">
                                            @if($pelanggan->photo)
                                                <img src="{{ asset('storage/'.$pelanggan->photo) }}"
                                                     alt="{{ $pelanggan->name }}"
                                                     class="avatar-img"
                                                     onerror="this.src='{{ asset('assets/img/default-150x150.png') }}'">
                                            @else
                                                <img src="https://ui-avatars.com/api/?name={{ urlencode($pelanggan->name) }}&size=50&background={{ $bgColor }}&color=fff&bold=true&font-size=0.5"
                                                     onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'50\' height=\'50\'%3E%3Crect width=\'50\' height=\'50\' fill=\'%23{{ $bgColor }}\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' dominant-baseline=\'middle\' text-anchor=\'middle\' fill=\'white\' font-size=\'20\' font-weight=\'bold\'%3E{{ $initials }}%3C/text%3E%3C/svg%3E';"
                                                     class="avatar-img"
                                                     alt="{{ $pelanggan->name }}"
                                                     style="width: 50px; height: 50px; object-fit: cover; border: 2px solid #ddd;">
                                            @endif
                                        </div>
                                        <div class="customer-info">
                                            <div class="customer-name">{{ $pelanggan->name }}</div>
                                            <p class="customer-email">{{ $pelanggan->email }}</p>
                                            <p class="customer-transactions">{{ $pelanggan->penjualan_count }} transaksi</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="card-footer-simple text-center">
                                <a href="{{ route('pelanggan.index') }}" class="btn-link">Lihat Semua Pelanggan <i class="fas fa-arrow-right ml-1"></i></a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="col-lg-4 mb-4">
                <div class="simple-card">
                    <div class="card-header-simple">
                        <h5 class="mb-0"><i class="fas fa-history mr-2"></i>Transaksi Terbaru</h5>
                    </div>
                    <div class="card-body-simple p-0">
                        @if($recent->isEmpty())
                            <div class="p-4 text-center text-muted">
                                <i class="fas fa-inbox fa-2x mb-2"></i>
                                <p class="mb-0">Belum ada transaksi</p>
                            </div>
                        @else
                            <div class="transaction-list">
                                @foreach($recent as $trx)
                                    <div class="transaction-item">
                                        <div class="transaction-icon">
                                            <i class="fas fa-receipt"></i>
                                        </div>
                                        <div class="transaction-info">
                                            <div class="transaction-code">{{ $trx->no_transaksi }}</div>
                                            <small class="text-muted">{{ $trx->tanggal_penjualan->format('d M Y, H:i') }}</small>
                                        </div>
                                        <div class="transaction-amount">
                                            <strong>Rp{{ number_format($trx->total_harga, 0, ',', '.') }}</strong>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="card-footer-simple text-center">
                                <a href="{{ route('penjualan.index') }}" class="btn-link">Buat Transaksi Baru <i class="fas fa-arrow-right ml-1"></i></a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Simple Dashboard Styles */
.stat-card {
    background: rgb(255, 255, 255);
    border-radius: 15px;
    padding: 20px;
    display: flex;
    align-items: center;
    box-shadow: 0 2px 10px rgba(253, 253, 253, 0.1);
    transition: transform 0.2s, box-shadow 0.2s;
    min-height: 120px;
    border-left: 4px solid #3b3a3a;
    flex-direction: column;
    justify-content: center;
    text-align: center;
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 20px rgba(108, 117, 125, 0.2);
    border-left-color: #495057;
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: rgb(255, 255, 255);
    font-size: 24px;
    margin-bottom: 10px;
    flex-shrink: 0;
}

.stat-content {
    flex: 1;
}

.stat-number {
    font-size: 28px;
    font-weight: 700;
    margin: 0 0 5px 0;
    color: #2c3e50;
}

.stat-label {
    font-size: 14px;
    color: #7f8c8d;
    margin: 0 0 5px 0;
}

.simple-card {
    background: rgb(255, 255, 255);
    border-radius: 15px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    overflow: hidden;
    height: 100%;
}

.card-header-simple {
    padding: 20px;
    border-bottom: 2px solid #000000;
    background: #ffffff;
}

.card-body-simple {
    padding: 20px;
}

.card-footer-simple {
    padding: 15px 20px;
    border-top: 2px solid #6c757d;
    background: #f8f9fa;
}

.transaction-list {
    max-height: 350px;
    overflow-y: auto;
}

.transaction-item {
    display: flex;
    align-items: center;
    padding: 15px 20px;
    border-bottom: 1px solid #ecf0f1;
    transition: background 0.2s;
}

.transaction-item:hover {
    background: #f8f9fa;
}

.transaction-item:last-child {
    border-bottom: none;
}

.transaction-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 15px;
    flex-shrink: 0;
}

.transaction-info {
    flex: 1;
}

.transaction-code {
    font-weight: 600;
    color: #2c3e50;
    font-size: 14px;
}

.transaction-amount {
    font-size: 16px;
    color: #27ae60;
    font-weight: 600;
}



.btn-link {
    color: #000000;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.2s;
}

.btn-link:hover {
    color: #333333;
    text-decoration: none;
}



/* Customer Card Styles */
.customer-card {
    display: flex;
    align-items: center;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 12px;
    transition: box-shadow 0.2s;
}

.customer-card:hover {
    box-shadow: 0 3px 15px rgba(0, 0, 0, 0.1);
}

.customer-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    overflow: hidden;
    margin-right: 15px;
    flex-shrink: 0;
}

.avatar-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.customer-info {
    flex: 1;
}

.customer-name {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 2px;
    font-size: 16px;
}

.customer-email {
    font-size: 12px;
    color: #7f8c8d;
    margin: 0 0 2px 0;
}

.customer-transactions {
    font-size: 12px;
    color: #7f8c8d;
    margin: 0;
}

.customer-list {
    max-height: 350px;
    overflow-y: auto;
}

.customer-list .customer-card {
    margin-bottom: 10px;
}

.customer-list .customer-card:last-child {
    margin-bottom: 0;
}

/* Scrollbar Styling */
.transaction-list::-webkit-scrollbar {
    width: 6px;
}

.transaction-list::-webkit-scrollbar-track {
    background: #ffffff;
}

.transaction-list::-webkit-scrollbar-thumb {
    background: #6c757d;
    border-radius: 3px;
}

.transaction-list::-webkit-scrollbar-thumb:hover {
    background: #495057;
}
</style>
@endsection
