<div class="p-6">
  <div class="flex items-center gap-6">
    <h1 class="text-2xl font-semibold shrink-0">Semester</h1>

    <!-- form search -->
    <div class="relative flex-1">
      <form data-search-form="semester">
        <input type="text" class="bg-gray-100 w-full rounded px-3 py-2 focus:outline-none border border-gray-300 pr-15" placeholder="Cari tahun semester..." data-search-input>

        <button type="button" class="hidden absolute top-1/2 -translate-y-1/2 right-10 text-xs text-red-500 cursor-pointer" data-action="clear-input">
          <i class="fa-solid fa-x"></i>
        </button>

        <button type="submit" class="absolute top-1/2 -translate-y-1/2 right-2 text-gray-500 cursor-pointer">
          <i class="fa-solid fa-magnifying-glass"></i>
        </button>

        <div class="hidden absolute w-full bg-white shadow border border-gray-300 rounded overflow-hidden max-h-90 overflow-y-auto" data-search-suggestion></div>
      </form>
    </div>

    <button class="bg-gray-100 rounded hover:bg-gray-200 p-2 cursor-pointer" data-action="tambah-semester">
      <i class="fa-solid fa-plus"></i><span>Tambah</span>
    </button>
  </div>

  <!-- table -->
  <div class="overflow-hidden rounded w-full mt-8">
    <table class="w-full border border-gray-300">
      <thead class="bg-indigo-500 text-white">
        <tr class="w-full">
          <th class="px-4 py-2 text-left">No</th>
          <th class="px-4 py-2 text-left">Tahun Ajaran</th>
          <th class="px-4 py-2 text-left">Semester</th>
          <th class="px-4 py-2 text-left">Tgl Mulai</th>
          <th class="px-4 py-2 text-left">Tgl Selesai</th>
          <th class="px-4 py-2 text-left">Status</th>
          <th class="px-4 py-2 text-left">Action</th>
        </tr>
      </thead>
      <tbody data-admin-semester-table></tbody>
    </table>

    <div class="mt-6 flex items-center justify-center p-4 gap-4" data-pagination="semester"></div>
  </div>
</div>

<div class="opacity-0 invisible transition-all duration-300 fixed inset-0 bg-black/50 z-50 flex justify-center p-20" modal-semester>

  <div class="relative w-125">

    <button class="absolute -right-3 -top-3 z-10 text-red-500 bg-gray-100 hover:bg-white px-1 py-0.5 cursor-pointer border border-gray-300 rounded-full translate-y-3.75 transition-transform duration-300" data-action="close-modal-semester">
      <i class="fa-solid fa-x"></i>
    </button>

    <div class="bg-white rounded-lg shadow-lg max-h-120 overflow-y-auto p-6 translate-y-3.75 transition-transform duration-300" data-modal-content>

      <h2 class="text-lg font-semibold">Tambah Semester</h2>
      <hr class="mt-2 text-gray-300">

      <form action="" data-form-semester>
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

        <input type="hidden" name="id" value="<?= ($tahun_ajaran['id'] ?? '') ?>">

        <div class="mt-4 w-full flex">
          <label for="nama" class="w-30 inline-block pt-1">Tahun Ajaran</label>
          <span class="mr-2 pt-1">: </span> 

          <div class="flex-1 flex-col">
            <select name="tahun_ajaran_id" id="tahun_ajaran_id" class="border border-gray-300 rounded focus:outline-none cursor-pointer w-full px-2 py-1" required>
              <option value="">-- Pilih Tahun Ajaran --</option>

              <?php
              /** @var array $tahun_ajaran */
              ?>
              <?php foreach ($tahun_ajaran as $ta): ?>
                <option value="<?= $ta['id'] ?>" <?= (($semester['tahun_ajaran_id'] ?? '') == $ta['id']) ? 'selected' : '' ?>>
                  <?= htmlspecialchars($ta['nama']) ?>
                </option>
              <?php endforeach; ?>

            </select>
            <span class="text-red-500 italic text-sm" data-error-field="tahun_ajaran_id"></span>
          </div>
        </div>

        <div class="mt-4 w-full flex">
          <label for="nama" class="w-30 inline-block pt-1">Nama</label>
          <span class="mr-2 pt-1">: </span>

          <div class="flex-1 flex-col">
            <select name="nama" id="nama" class="border border-gray-300 rounded focus:outline-none cursor-pointer w-full px-2 py-1">
              <option value="Ganjil" <?= ($semester['nama'] ?? '') === "Ganjil" ? 'selected' : '' ?>>Ganjil</option>
              <option value="Genap" <?= ($semester['nama'] ?? '') === "Genap" ? 'selected' : '' ?>>Genap</option>
            </select>
            <span class="text-red-500 italic text-sm" data-error-field="nama"></span>
          </div>
        </div>

        <div class="mt-4 w-full flex">
          <label for="tanggal_mulai" class="w-30 inline-block pt-1">Tanggal Mulai</label>
          <span class="mr-2 pt-1">: </span>

          <div class="flex-1 flex-col">
            <input type="date" name="tanggal_mulai" value="<?= $semester['tanggal_mulai'] ?? '' ?>" class="w-full border border-gray-400 px-2 py-1 rounded focus:outline-none">
            <span class="text-red-500 italic text-sm" data-error-field="tanggal_mulai"></span>
          </div>
        </div>

        <div class="mt-4 w-full flex">
          <label for="tanggal_selesai" class="w-30 inline-block pt-1">Tanggal Selesai</label>
          <span class="mr-2 pt-1">: </span>

          <div class="flex-1 flex-col">
            <input type="date" name="tanggal_selesai" value="<?= $semester['tanggal_selesai'] ?? '' ?>" class="w-full border border-gray-400 px-2 py-1 rounded focus:outline-none">
            <span class="text-red-500 italic text-sm" data-error-field="tanggal_selesai"></span>
          </div>
        </div>

        <button class="border bg-green-600 text-white hover:bg-green-500 px-2 py-1 cursor-pointer rounded mt-4 mx-auto block">Simpan</button>

      </form>
    </div>
  </div>
</div>