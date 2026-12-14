<div class="p-6">
  <div class="flex items-center gap-6">
    <h1 class="text-2xl font-semibold shrink-0">Kurikulum Merdeka</h1>

    <!-- form search -->
    <div class="relative flex-1">
      <form admin-search-form="kurikulum-merdeka">
        <input type="text" class="bg-gray-100 w-full rounded px-3 py-2 focus:outline-none border border-gray-300 pr-15" placeholder="Cari data..." search-input>

        <button type="button" class="hidden absolute top-1/2 -translate-y-1/2 right-10 text-xs text-red-500 cursor-pointer" admin-action="clear-input">
          <i class="fa-solid fa-x"></i>
        </button>

        <button type="submit" class="absolute top-1/2 -translate-y-1/2 right-2 text-gray-500 cursor-pointer">
          <i class="fa-solid fa-magnifying-glass"></i>
        </button>

        <div class="hidden absolute w-full bg-white shadow border border-gray-300 rounded overflow-hidden max-h-90 overflow-y-auto" data-search-suggestion></div>
      </form>
    </div>

    <button class="bg-gray-100 rounded hover:bg-gray-200 p-2 cursor-pointer" admin-action="tambah-kurikulum-merdeka">
      <i class="fa-solid fa-plus"></i><span>Tambah</span>
    </button>
  </div>

  <!-- table -->
  <div class="overflow-hidden rounded w-full mt-8">
    <table class="w-full border border-gray-300">
      <thead class="bg-indigo-500 text-white">
        <tr class="w-full">
          <th class="px-4 py-2 text-left">No</th>
          <th class="px-4 py-2 text-left">Mata Pelajaran</th>
          <th class="px-4 py-2 text-left">Tingkat</th>
          <th class="px-4 py-2 text-left">Fase</th>
          <th class="px-4 py-2 text-left">Jenis</th>
          <th class="px-4 py-2 text-left">Action</th>
        </tr>
      </thead>
      <tbody admin-table-kurikulum-merdeka></tbody>
    </table>

    <div class="mt-6 flex items-center justify-center p-4 gap-4" admin-pagination="kurikulum-merdeka"></div>
  </div>
</div>

<div class="opacity-0 invisible transition-all duration-300 fixed inset-0 bg-black/50 z-50 flex justify-center p-15" modal-admin-tambah-kurikulum-merdeka>

  <div class="relative w-155 translate-y-3.75 transition-transform duration-300" modal-content>

    <button class="absolute -right-3 -top-3 z-10 text-red-500 bg-gray-100 hover:bg-white px-1 py-0.5 cursor-pointer border border-gray-300 rounded-full" admin-action="close-modal">
      <i class="fa-solid fa-x"></i>
    </button>

    <div class="bg-white rounded-lg shadow-lg max-h-130 overflow-y-auto p-10">

      <form action="" admin-form-kurikulum-merdeka>
        <h2 class="text-lg font-semibold" admin-title-form></h2> 
        <hr class="mt-2 text-gray-300">

        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

        <input type="hidden" name="id" value="<?= ($strukturKurikulum['id'] ?? '') ?>">

        <div class="mt-4 w-full flex">
          <label for="nama" class="w-30 inline-block pt-1">Mata Pelajaran</label>
          <span class="mr-2 pt-1">: </span>

          <div class="flex-1 flex-col">
            <select name="mapel_id" id="mapel_id" class="border border-gray-300 rounded focus:outline-none cursor-pointer w-full px-2 py-1">
              <option value="">-- Pilih Mata Pelajaran --</option>

              <?php
              /** @var array $mapel */
              ?>
              <?php foreach ($mapel as $item): ?>
                <option value="<?= $item['id'] ?>">
                  <?= htmlspecialchars($item['nama']) ?>
                </option>
              <?php endforeach; ?>

            </select>
            <span class="text-red-500 italic text-sm" data-error-field="mapel_id"></span>
          </div>
        </div>

        <div class="mt-4 w-full flex">
          <label for="tingkat" class="w-30 inline-block pt-1">Tingkat</label>
          <span class="mr-2 pt-1">: </span>

          <div class="flex-1 flex-col">
            <select name="tingkat" id="tingkat" class="border border-gray-300 rounded focus:outline-none cursor-pointer w-full px-2 py-1">
              <option value="">-- Pilih Tingkat --</option>

              <option value="X">X</option>
              <option value="XI">XI</option>
              <option value="XII">XII</option>
            </select>
            <span class="text-red-500 italic text-sm" data-error-field="tingkat"></span>
          </div>
        </div>

        <div class="mt-4 w-full flex">
          <label for="fase" class="w-30 inline-block pt-1">Fase</label>
          <span class="mr-2 pt-1">: </span>

          <div class="flex-1 flex-col">
            <select name="fase" id="fase" class="border border-gray-300 rounded focus:outline-none cursor-pointer w-full px-2 py-1">
              <option value="">-- Pilih Fase --</option>

              <option value="E">E</option>
              <option value="F">F</option>
            </select>
            <span class="text-red-500 italic text-sm" data-error-field="fase"></span>
          </div>
        </div>

        <div class="mt-4 w-full flex">
          <label for="jenis" class="w-30 inline-block pt-1">Jenis</label>
          <span class="mr-2 pt-1">: </span>

          <div class="flex-1 flex-col">
            <select name="jenis" id="jenis" class="border border-gray-300 rounded focus:outline-none cursor-pointer w-full px-2 py-1">
              <option value="">-- Pilih Jenis --</option>

              <option value="wajib">Wajib</option>
              <option value="pilihan">Pilihan</option>
            </select>
            <span class="text-red-500 italic text-sm" data-error-field="jenis"></span>
          </div>
        </div>

        <button class="border bg-green-600 text-white hover:bg-green-500 px-2 py-1 cursor-pointer rounded mt-4 mx-auto block">Simpan</button>

      </form>
    </div>
  </div>
</div>