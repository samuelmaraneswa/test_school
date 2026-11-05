<div class="p-8">
  <!-- top -->
  <div class="">
    <h1 class="text-2xl font-bold"><?= ($user['nama_lengkap'] ?? '') ?></h1>

    <hr class="my-4">

    <div class="flex items-center font-semibold text-lg">
      <label for="" class="block w-30">Status</label>
      :<span class="ml-2">Pegawai</span>
    </div>
  </div>

  <!-- body -->
  <div class="flex mt-6 gap-12 items-start">
    <!-- kiri -->
    <div class="">
      <img src="<?= BASE_URL . "/assets/images/" . (!empty($user['avatar']) ? 'users/avatar/' . $user['avatar'] : 'img-default.png') ?>" alt="" class="h-80 w-60 object-contain bg-gray-200 rounded">
    </div>

    <!-- kanan -->
    <div class="space-y-4">

      <div class="flex items-center">
        <label for="" class="block w-40">Nama Lengkap</label>
        :<span class="ml-2"><?= ($user['nama_lengkap'] ?? '') ?></span>
      </div>

      <div class="flex items-center mt-2">
        <label for="" class="block w-40">Kode Pegawai</label>
        :<span class="ml-2"><?= ($user['kode_pegawai'] ?? '') ?></span>
      </div>

      <div class="flex items-center mt-2">
        <label for="" class="block w-40">NIK</label>
        :<span class="ml-2"><?= ($user['nik'] ?? '-') ?></span>
      </div>

      <div class="flex items-center mt-2">
        <label for="" class="block w-40">Jenis Kelamin</label>
        :<span class="ml-2"><?= ($user['jenis_kelamin'] ?? '') ?></span>
      </div>

      <div class="flex items-center mt-2">
        <label for="" class="block w-40">Tanggal Lahir</label>
        :<span class="ml-2"><?= ($user['tanggal_lahir'] ?? '-') ?></span>
      </div>

      <div class="flex items-center mt-2">
        <label for="" class="block w-40">Tempat Lahir</label>
        :<span class="ml-2"><?= ($user['tempat_lahir'] ?? '-') ?></span>
      </div>

      <div class="flex items-center mt-2">
        <label for="" class="block w-40">Alamat</label>
        :<span class="ml-2"><?= ($user['alamat'] ?? '-') ?></span>
      </div>

      <div class="flex items-center mt-2">
        <label for="" class="block w-40">No HP Lahir</label>
        :<span class="ml-2"><?= ($user['no_hp'] ?? '-') ?></span>
      </div>

      <div class="flex items-center mt-2">
        <label for="" class="block w-40">Email</label>
        :<span class="ml-2"><?= ($user['email'] ?? '-') ?></span>
      </div>

    </div>
  </div>
</div>