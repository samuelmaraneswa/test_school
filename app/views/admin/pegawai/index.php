<div class="p-6">
  <!-- header -->
  <div class="flex items-center gap-6">
    <h1 class="text-2xl font-semibold shrink-0">Pegawai</h1>

    <!-- form search -->
    <div class="relative flex-1">
      <form data-search-form="pegawai">
        <input type="text" class="bg-gray-100 w-full rounded px-3 py-2 focus:outline-none border border-gray-300 pr-15" placeholder="Cari Pegawai..." data-search-input>

        <button type="button" class="hidden absolute top-1/2 -translate-y-1/2 right-10 text-xs text-red-500 cursor-pointer" data-action="clear-input">
          <i class="fa-solid fa-x"></i>
        </button>

        <button type="submit" class="absolute top-1/2 -translate-y-1/2 right-2 text-gray-500" data-action="submit-pegawai-search">
          <i class="fa-solid fa-magnifying-glass"></i>
        </button>

        <div class="hidden absolute w-full bg-white shadow border border-gray-500 rounded overflow-hidden max-h-90 overflow-y-auto" data-search-suggestion></div>
      </form>
    </div>

    <a href="<?= BASE_URL ?>/admin/pegawai/tambah" class="bg-gray-100 rounded hover:bg-gray-200 p-2 cursor-pointer" data-action="navigate-admin">
      <i class="fa-solid fa-plus"></i><span>Tambah</span>
    </a>
  </div>

  <!-- table -->
  <div class="overflow-hidden rounded w-full mt-8">
    <table class="w-full">
      <thead class="bg-indigo-500 text-white">
        <tr class="w-full">
          <th class="px-4 py-2 text-left">No</th>
          <th class="px-4 py-2 text-left">Nama</th>
          <th class="px-4 py-2 text-left">Jabatan</th>
          <th class="px-4 py-2 text-left">Login ID</th>
          <th class="px-4 py-2 text-left">Action</th>
        </tr>
      </thead>
      <tbody data-admin-pegawai-table></tbody>
    </table>
    
    <div class="mt-6 flex items-center justify-center p-4 gap-4" data-pagination="pegawai"></div>
  </div>
</div>