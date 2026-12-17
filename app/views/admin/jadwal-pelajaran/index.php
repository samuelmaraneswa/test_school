<div class="p-6">
  <div class="flex items-center gap-6">
    <h1 class="text-2xl font-semibold shrink-0">Jadwal Pelajaran</h1>

    <!-- form search -->
    <div class="relative flex-1">
      <form admin-search-form="jadwal-pelajaran">
        <input type="text" class="bg-gray-100 w-full rounded px-3 py-2 focus:outline-none border border-gray-300 pr-15" placeholder="Cari Jadwal Pelajaran..." search-input>

        <button type="button" class="hidden absolute top-1/2 -translate-y-1/2 right-10 text-xs text-red-500 cursor-pointer" admin-action="clear-input">
          <i class="fa-solid fa-x"></i>
        </button>

        <button type="submit" class="absolute top-1/2 -translate-y-1/2 right-2 text-gray-500 cursor-pointer">
          <i class="fa-solid fa-magnifying-glass"></i>
        </button>

        <div class="hidden absolute w-full bg-white shadow border border-gray-300 rounded overflow-hidden max-h-90 overflow-y-auto" data-search-suggestion></div>
      </form>
    </div>

    <button class="bg-gray-100 rounded hover:bg-gray-200 p-2 cursor-pointer" admin-action="tambah-jadwal-pelajaran">
      <i class="fa-solid fa-plus"></i><span>Tambah</span>
    </button>
  </div>

  <!-- table -->
  <div class="overflow-hidden rounded w-full mt-8">
    <table class="w-full border border-gray-300">
      <thead class="bg-indigo-500 text-white">
        <tr class="w-full">
          <th class="px-4 py-2 text-left">No</th>
          <th class="px-4 py-2 text-left">Hari</th>
          <th class="px-4 py-2 text-left">Jam Mulai</th>
          <th class="px-4 py-2 text-left">Jam Selesai</th>
          <th class="px-4 py-2 text-left">Kelas</th>
          <th class="px-4 py-2 text-left">Mata Pelajaran</th>
          <th class="px-4 py-2 text-left">Guru</th>
          <th class="px-4 py-2 text-left">Semester</th>
          <th class="px-4 py-2 text-left">Tahun</th>
          <th class="px-4 py-2 text-left">Action</th>
        </tr>
      </thead>
      <tbody admin-table-jadwal-pelajaran></tbody>
    </table>

    <div class="mt-6 flex items-center justify-center p-4 gap-4" admin-pagination="jadwal-pelajaran"></div>
  </div>
</div>

<div class="opacity-0 invisible transition-all duration-300 fixed inset-0 bg-black/50 z-50 flex justify-center p-4" modal-admin-jadwal-pelajaran>

  <div class="relative w-150 translate-y-3.75 transition-transform duration-300" modal-content>

    <button class="absolute -right-3 -top-3 z-10 text-red-500 bg-gray-100 hover:bg-white px-1 py-0.5 cursor-pointer border border-gray-300 rounded-full" admin-action="close-modal">
      <i class="fa-solid fa-x"></i>
    </button>

    <div class="bg-white rounded-lg shadow-lg max-h-132 overflow-y-auto p-6">

      <form action="" admin-form-jadwal-pelajaran>
        <h2 class="text-lg font-semibold" admin-title-form></h2>
        <hr class="mt-2 text-gray-300">

        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

        <input type="hidden" name="id" value="">

        <div class="mt-4 w-full flex">
          <label for="hari" class="w-30 inline-block pt-1">Hari</label>
          <span class="mr-2 pt-1">: </span>

          <div class="flex-1 flex-col">
            <select name="hari" id="hari" class="border rounded w-full px-2 py-1 focus:outline-none cursor-pointer">
              <option value="">-- Pilih Hari --</option>
              <option value="Senin">Senin</option>
              <option value="Selasa">Selasa</option>
              <option value="Rabu">Rabu</option>
              <option value="Kamis">Kamis</option>
              <option value="Jumat">Jumat</option>
              <option value="Sabtu">Sabtu</option>
            </select>
            <span class="text-red-500 italic text-sm" data-error-field="hari"></span>
          </div>
        </div>

        <div class="mt-4 w-full flex">
          <label for="jam_mulai" class="w-30 inline-block pt-1">Jam Mulai</label>
          <span class="mr-2 pt-1">: </span>

          <div class="flex-1 flex-col">
            <input type="time" name="jam_mulai" id="jam_mulai" class="border rounded w-full px-2 py-1 focus:outline-none" placeholder="Jam Mulai...">
            <span class="text-red-500 italic text-sm" data-error-field="jam_mulai"></span>
          </div>
        </div>

        <div class="mt-4 w-full flex">
          <label for="jam_selesai" class="w-30 inline-block pt-1">Jam Selesai</label>
          <span class="mr-2 pt-1">: </span>

          <div class="flex-1 flex-col">
            <input type="time" name="jam_selesai" id="jam_selesai" class="border rounded w-full px-2 py-1 focus:outline-none" placeholder="Jam Selesai...">
            <span class="text-red-500 italic text-sm" data-error-field="jam_selesai"></span>
          </div>
        </div>

        <div class="mt-4 w-full flex">
          <label for="kelas_id" class="w-30 inline-block pt-1">Kelas</label>
          <span class="mr-2 pt-1">: </span>

          <div class="flex-1 flex-col">
            <select name="kelas_id" id="kelas_id" class="border border-gray-300 rounded focus:outline-none cursor-pointer w-full px-2 py-1">
              <option value="">-- Pilih Kelas --</option>

              <?php
              /** @var array $kelas */
              ?>
              <?php foreach ($kelas as $item): ?>
                <option value="<?= $item['id'] ?>">
                  <?= htmlspecialchars($item['nama']) ?>
                </option>
              <?php endforeach; ?>

            </select>
            <span class="text-red-500 italic text-sm" data-error-field="kelas_id"></span>
          </div>
        </div>

        <!-- mata pelajaran -->
        <div class="mt-4 w-full flex">
          <label for="mapel" class="w-30 inline-block pt-1">Mata Pelajaran</label>
          <span class="mr-2 pt-1">: </span>

          <div class="flex-1">
            <div class="flex justify-center relative">
              <input type="text" id="mapel" autocomplete="off" placeholder="Cari mata pelajaran..." class="border rounded w-full px-2 py-1 focus:outline-none">

              <button type="button" class="hidden absolute hover:bg-gray-100 rounded-full px-1.25 py-1 top-1/2 -translate-y-1/2 right-1 text-xs text-red-500 cursor-pointer" admin-action="clear-input-mapel">
                <i class="fa-solid fa-x"></i>
              </button>

            </div>
            <input type="hidden" name="mapel_id" id="mapel_id">

            <div class="hidden absolute w-full bg-white shadow border border-gray-300 rounded max-h-48 overflow-y-auto z-50" data-mapel-suggestion></div>

            <span class="text-red-500 italic text-sm" data-error-field="mapel_id"></span>
          </div>
        </div>

        <!-- pegawai -->
        <div class="mt-4 w-full flex">
          <label for="pegawai" class="w-30 inline-block pt-1">Pegawai</label>
          <span class="mr-2 pt-1">: </span>

          <div class="flex-1 flex-col">
            <select name="pegawai_id" id="pegawai_id" class="border border-gray-300 rounded focus:outline-none cursor-pointer w-full px-2 py-1">
              <option value="">-- Pilih Pegawai --</option>

              <?php
              /** @var array $pegawai */
              ?>
              <?php foreach ($pegawai as $item): ?>
                <option value="<?= $item['id'] ?>">
                  <?= htmlspecialchars($item['nama']) ?>
                </option>
              <?php endforeach; ?>

            </select>
            <span class="text-red-500 italic text-sm" data-error-field="pegawai_id"></span>
          </div>
        </div>

        <!-- semester -->
        <div class="mt-4 w-full flex">
          <label for="semester_id" class="w-30 inline-block pt-1">Semester</label>
          <span class="mr-2 pt-1">: </span>

          <div class="flex-1 flex-col">
            <select name="semester_id" id="semester_id" class="border border-gray-300 rounded focus:outline-none cursor-pointer w-full px-2 py-1">
              <option value="">-- Pilih semester --</option>

              <?php
              /** @var array $semester */
              ?>
              <?php foreach ($semester as $item): ?>
                <option value="<?= $item['id'] ?>">
                  <?= htmlspecialchars($item['nama'] . ' - ' . $item['tahun_ajaran']) ?>
                </option>
              <?php endforeach; ?>

            </select>
            <span class="text-red-500 italic text-sm" data-error-field="semester_id"></span>
          </div>
        </div>

        <div class="mt-4 w-full flex">
          <label for="tahun_id" class="w-30 inline-block pt-1">Tahun</label>
          <span class="mr-2 pt-1">: </span>

          <div class="flex-1 flex-col">
            <select name="tahun_id" id="tahun_id" class="border border-gray-300 rounded focus:outline-none cursor-pointer w-full px-2 py-1">
              <option value="">-- Pilih Tahun --</option>

              <?php
              /** @var array $tahun_ajaran */
              ?>
              <?php foreach ($tahun_ajaran as $item): ?>
                <option value="<?= $item['id'] ?>">
                  <?= htmlspecialchars($item['nama']) ?>
                </option>
              <?php endforeach; ?>

            </select>
            <span class="text-red-500 italic text-sm" data-error-field="tahun_id"></span>
          </div>
        </div>

        <button class="border bg-green-600 text-white hover:bg-green-500 px-2 py-1 cursor-pointer rounded mt-4 mx-auto block">Simpan</button>

      </form>
    </div>
  </div>
</div>