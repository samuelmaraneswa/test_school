<div class="p-6">
  <div class="flex items-center gap-6">
    <h1 class="text-2xl font-semibold shrink-0">Mata Pelajaran</h1>

    <!-- form search -->
    <div class="relative flex-1">
      <form admin-search-form="mapel">
        <input type="text" class="bg-gray-100 w-full rounded px-3 py-2 focus:outline-none border border-gray-300 pr-15" placeholder="Cari mata pelajaran..." search-input>

        <button type="button" class="hidden absolute top-1/2 -translate-y-1/2 right-10 text-xs text-red-500 cursor-pointer" admin-action="clear-input">
          <i class="fa-solid fa-x"></i>
        </button>

        <button type="submit" class="absolute top-1/2 -translate-y-1/2 right-2 text-gray-500 cursor-pointer">
          <i class="fa-solid fa-magnifying-glass"></i>
        </button>

        <div class="hidden absolute w-full bg-white shadow border border-gray-300 rounded overflow-hidden max-h-90 overflow-y-auto" data-search-suggestion></div>
      </form>
    </div>

    <button class="bg-gray-100 rounded hover:bg-gray-200 p-2 cursor-pointer" admin-action="tambah-mapel">
      <i class="fa-solid fa-plus"></i><span>Tambah</span>
    </button>
  </div>

  <!-- table -->
  <div class="overflow-hidden rounded w-full mt-8">
    <table class="w-full border border-gray-300">
      <thead class="bg-indigo-500 text-white">
        <tr class="w-full">
          <th class="px-4 py-2 text-left">No</th>
          <th class="px-4 py-2 text-left">Nama</th>
          <th class="px-4 py-2 text-left">Kode</th>
          <th class="px-4 py-2 text-left">Status</th>
          <th class="px-4 py-2 text-left">Action</th>
        </tr>
      </thead>
      <tbody admin-table-mapel></tbody>
    </table>

    <div class="mt-6 flex items-center justify-center p-4 gap-4" admin-pagination="mapel"></div>
  </div>
</div>

<div class="opacity-0 invisible transition-all duration-300 fixed inset-0 bg-black/50 z-50 flex justify-center p-20" admin-modal-mapel>

  <div class="relative w-125 translate-y-3.75 transition-transform duration-300" modal-content>

    <button class="absolute -right-3 -top-3 z-10 text-red-500 bg-gray-100 hover:bg-white px-1 py-0.5 cursor-pointer border border-gray-300 rounded-full" admin-action="close-modal-mapel">
      <i class="fa-solid fa-x"></i>
    </button>

    <div class="bg-white rounded-lg shadow-lg max-h-90 overflow-y-auto p-6">

      <form action="" admin-form-mapel>
        <h2 class="text-lg font-semibold" title-form></h2>
        <hr class="mt-2 text-gray-300">

        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

        <input type="hidden" name="id" value="<?= ($mapel['id'] ?? '') ?>">

        <div class="mt-4 w-full flex">
          <label for="nama" class="w-30 inline-block pt-1">Nama</label>
          <span class="mr-2 pt-1">: </span>

          <div class="flex-1 flex-col">
            <input type="text" name="nama" placeholder="Nama..." value="<?= $mapel['nama'] ?? '' ?>" class="w-full border border-gray-400 px-2 py-1 rounded focus:outline-none" autocomplete="off">
            <span class="text-red-500 italic text-sm" data-error-field="nama"></span>
          </div>
        </div>

        <div class="mt-4 w-full flex">
          <label for="kelompok_id" class="w-30 inline-block pt-1">Kelompok</label>
          <span class="mr-2 pt-1">: </span>

          <div class="flex-1 flex-col">
            <select name="kelompok_id" id="kelompok_id"
              class="border border-gray-300 rounded focus:outline-none cursor-pointer w-full px-2 py-1">

              <option value="">-- Tanpa Kelompok --</option>

              <?php /**@var array $kelompok**/ foreach ($kelompok as $item): ?>
                <option value="<?= $item['id'] ?>"
                  <?= (($mapel['kelompok_id'] ?? '') == $item['id']) ? 'selected' : '' ?>>
                  <?= htmlspecialchars($item['nama']) ?>
                </option>
              <?php endforeach; ?>

            </select>

            <span class="text-red-500 italic text-sm" data-error-field="kelompok_id"></span>
          </div>
        </div>

        <div class="mt-4 w-full flex">
          <label for="kode" class="w-30 inline-block pt-1">Kode</label>
          <span class="mr-2 pt-1">: </span>

          <div class="flex-1 flex-col">
            <input type="text" name="kode" placeholder="Kode..." value="<?= $mapel['kode'] ?? '' ?>" class="w-full border border-gray-400 px-2 py-1 rounded focus:outline-none" autocomplete="off">
            <span class="text-red-500 italic text-sm" data-error-field="kode"></span>
          </div>
        </div>

        <button class="border bg-green-600 text-white hover:bg-green-500 px-2 py-1 cursor-pointer rounded mt-4 mx-auto block">Simpan</button>

      </form>
    </div>
  </div>
</div>