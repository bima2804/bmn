<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="#" class="brand-link">
      <img src="https://img.icons8.com/?size=100&id=W4ZV--femrbv&format=png&color=ffffff" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">BMN</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="templates/dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">Petugas BMN</a>
        </div>
      </div>

      <!-- SidebarSearch Form -->
      <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

  <li class="nav-item">
    <a href="{{ url('/') }}" class="nav-link active">
      <i class="nav-icon fas fa-th"></i>
      <p>Dashboard</p>
    </a>
  </li>

  <li class="nav-item">
    <a href="{{ route('pengadaan.index') }}" class="nav-link">
      <i class="nav-icon fas fa-box"></i>
      <p>Pengadaan</p>
    </a>
  </li>

  <li class="nav-item">
    <a href="{{ route('distribusi.index') }}" class="nav-link">
      <i class="nav-icon fas fa-truck"></i>
      <p>Distribusi</p>
    </a>
  </li>

  <li class="nav-item">
    <a href="{{ route('pemakaian.index') }}" class="nav-link">
      <i class="nav-icon fas fa-clipboard-list"></i>
      <p>Pemakaian</p>
    </a>
  </li>

  <li class="nav-item">
    <a href="{{ route('pengembalian.index') }}" class="nav-link">
      <i class="nav-icon fas fa-undo"></i>
      <p>Pengembalian</p>
    </a>
  </li>

  <li class="nav-item">
    <a href="{{ route('penghapusan.index') }}" class="nav-link">
      <i class="nav-icon fas fa-trash-alt"></i>
      <p>Penghapusan</p>
    </a>
  </li>

</ul>
