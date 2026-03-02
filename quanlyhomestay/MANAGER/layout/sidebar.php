<div class="w-64 bg-emerald-800 text-white flex flex-col min-h-screen">

  <!-- LOGO -->
  <div class="p-6 text-center border-b border-emerald-700">
    <h1 class="text-2xl font-bold">Chủ cơ sở homestay</h1>
 
  </div>

  <!-- MENU -->
  <nav class="flex-1 px-4 py-6 space-y-2">

    <a href="dashboard.php"
       class="flex items-center space-x-3 px-4 py-3 hover:bg-emerald-700 rounded-lg">
      <i class="fas fa-home"></i>
      <span>Tổng quan</span>
    </a>

    <!-- <a href="dashboard.php?page=coso"
       class="flex items-center space-x-3 px-4 py-3 hover:bg-emerald-700 rounded-lg">
      <i class="fas fa-building"></i>
      <span>Thông tin cơ sở</span>
    </a> -->

    <a href="dashboard.php?page=phong"
       class="flex items-center space-x-3 px-4 py-3 hover:bg-emerald-700 rounded-lg">
      <i class="fas fa-bed"></i>
      <span>Quản lý phòng</span>
    </a>

    <a href="dashboard.php?page=tiennghi"
       class="flex items-center space-x-3 px-4 py-3 hover:bg-emerald-700 rounded-lg">
      <i class="fas fa-couch"></i>
      <span>Tiện nghi</span>
    </a>

    <a href="dashboard.php?page=datphong"
       class="flex items-center space-x-3 px-4 py-3 hover:bg-emerald-700 rounded-lg">
      <i class="fas fa-calendar-check"></i>
      <span>Đặt phòng</span>
    </a>

    <!-- <a href="dashboard.php?page=quanlydanhgia"
       class="flex items-center space-x-3 px-4 py-3 hover:bg-emerald-700 rounded-lg">
      <i class="fas fa-star"></i>
      <span>Đánh giá</span>
    </a> -->

    <a href="dashboard.php?page=doanhthu"
       class="flex items-center space-x-3 px-4 py-3 hover:bg-emerald-700 rounded-lg">
      <i class="fas fa-sack-dollar"></i>
      <span>Doanh thu</span>
    </a>

  </nav>

  <!-- LOGOUT -->
  <div class="p-4 border-t border-emerald-700">
    <a href="../logout.php"
       class="block text-center text-sm hover:bg-emerald-700 py-2 rounded">
      Đăng xuất
    </a>
  </div>

</div>
