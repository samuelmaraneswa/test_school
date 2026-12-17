<div class="hidden md:block md:fixed top-14 bottom-0 left-0 w-60 bg-gray-600 text-white overflow-y-auto">

  <h1 class="font-bold text-2xl text-center py-6">Menu</h1>

  <div class="" data-submenu-wrapper>
    <button class="flex items-center justify-between w-full px-4 py-2 border-t border-b border-gray-200 cursor-pointer hover:bg-white hover:text-black" data-action="toggle-submenu">
      <span>Users</span>
      <i class="fa-solid fa-chevron-down"></i>
    </button>

    <div class="hidden" data-submenu>
      <a href="<?= BASE_URL ?>/admin/users" class="block px-6 py-1 border-b border-gray-500 hover:bg-white hover:text-black text-[14px]" data-action="navigate-admin">All Users</a>
      <a href="<?= BASE_URL ?>/admin/pegawai" class="block px-6 py-1 border-b border-gray-500 hover:bg-white hover:text-black text-[14px]" data-action="navigate-admin">Pegawai</a>
      <a href="" class="block px-6 py-1 border-b border-gray-500 hover:bg-gray-500 text-[14px]">Siswa</a>
    </div>
  </div>

  <div class="">
    <a href="<?= BASE_URL ?>/admin/tahun-ajaran" class="flex items-center justify-between w-full px-4 py-2 border-t border-b border-gray-200 cursor-pointer hover:bg-white hover:text-black" data-action="navigate-admin">
      Tahun Ajaran
    </a>
  </div>

  <div class="">
    <a href="<?= BASE_URL ?>/admin/semester" class="flex items-center justify-between w-full px-4 py-2 border-t border-b border-gray-200 cursor-pointer hover:bg-white hover:text-black" data-action="navigate-admin">
      Semester
    </a>
  </div>

  <?php if (($authUser['role'] ?? '') === 'admin'): ?>
    <a href="<?= BASE_URL ?>/admin/artikels" class="block border-b border-gray-200 px-4 py-2 hover:bg-white hover:text-black" data-action="navigate-admin">Artikel</a>
  <?php endif ?>

  <div class="" data-submenu-wrapper>
    <button class="flex items-center justify-between w-full px-4 py-2 border-b border-gray-200 cursor-pointer hover:bg-white hover:text-black" data-action="toggle-submenu">
      <span>Kelas</span>
      <i class="fa-solid fa-chevron-down"></i>
    </button>

    <div class="hidden" data-submenu>
      <a href="<?= BASE_URL ?>/admin/kelas" class="block px-6 py-1 border-b border-gray-500 hover:bg-white hover:text-black text-[14px]" data-action="navigate-admin">Data Kelas</a>
      <a href="" class="block px-6 py-1 border-b border-gray-500 hover:bg-white hover:text-black text-[14px]">Wali Kelas</a>
    </div>
  </div>

  <div class="">
    <a href="<?= BASE_URL ?>/admin/mata-pelajaran" class="flex items-center justify-between w-full px-4 py-2 border-t border-b border-gray-200 cursor-pointer hover:bg-white hover:text-black" data-action="navigate-admin">
      Mata Pelajaran
    </a>
  </div>

  <div class="" data-submenu-wrapper>
    <button class="flex items-center justify-between w-full px-4 py-2 border-b border-gray-200 cursor-pointer hover:bg-white hover:text-black" data-action="toggle-submenu">
      <span>Akademik</span>
      <i class="fa-solid fa-chevron-down"></i>
    </button>

    <div class="hidden" data-submenu>
      <a href="<?= BASE_URL ?>/admin/struktur-kurikulum" class="block px-6 py-1 border-b border-gray-500 hover:bg-white hover:text-black text-[14px]" data-action="navigate-admin">Struktur Kurikulum</a>
      
      <a href="<?= BASE_URL ?>/admin/guru-mapel" class="block px-6 py-1 border-b border-gray-500 hover:bg-white hover:text-black text-[14px]" data-action="navigate-admin">Guru Mapel</a>
     
      <a href="<?= BASE_URL ?>/admin/riwayat-jabatan" class="block px-6 py-1 border-b border-gray-500 hover:bg-white hover:text-black text-[14px]" data-action="navigate-admin">Riwayat Jabatan</a>
      
      <a href="<?= BASE_URL ?>/admin/riwayat-penugasan" class="block px-6 py-1 border-b border-gray-500 hover:bg-white hover:text-black text-[14px]" data-action="navigate-admin">Riwayat Penugasan</a>
      
      <a href="<?= BASE_URL ?>/admin/jadwal-pelajaran" class="block px-6 py-1 border-b border-gray-500 hover:bg-white hover:text-black text-[14px]" data-action="navigate-admin">Jadwal Pelajaran</a>
    </div>
  </div>

</div>