<div class="mt-6">

  <form action="" enctype="multipart/form-data" data-form-register-pegawai>

    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

    <input type="hidden" name="id" value="<?= ($user['id'] ?? '') ?>" data-register-user-id>

    <div class="flex items-start mt-4">
      <label for="nama_lengkap" class="w-50 block pt-1">Nama Lengkap</label>
      <span class="mr-2 pt-1">:</span>

      <div class="flex-1">
        <input type="text" id="nama_lengkap" name="nama_lengkap" value="<?= ($user['nama_lengkap'] ?? '') ?>" placeholder="Nama Lengkap..." class="border border-gray-300 focus:outline-none px-3 py-1 w-full rounded" autocomplete="off" data-register-user-nama_lengkap>
        <p class="text-sm text-red-500 ml-4 italic" data-error-field="nama_lengkap"></p>
      </div>
    </div>

    <div class="flex items-start mt-4">
      <label for="login_id" class="w-50 block pt-1">Login Id</label>
      <span class="mr-2 pt-1">:</span>

      <div class="flex-1">
        <input type="text" id="login_id" name="login_id" value="<?= ($user['login_id'] ?? '') ?>" placeholder="Login Id" class="border border-gray-300 focus:outline-none px-3 py-1 w-full rounded text-gray-500 cursor-not-allowed" autocomplete="off" readonly data-register-user-login_id>
        <p class="text-sm text-red-500 ml-4 italic" data-error-field="login_id"></p>
      </div>
    </div>

    <div class="flex items-start mt-4" data-field-row="kode_pegawai">
      <label for="kode_pegawai" class="kode_pegawai w-50 block pt-1">Kode Pegawai</label>
      <span class="mr-2 pt-1">:</span>

      <div class="flex-1">
        <input type="text" id="kode_pegawai" name="kode_pegawai" value="<?= ($user['kode_pegawai'] ?? '') ?>" placeholder="Kode Pegawai..." class="border border-gray-300 focus:outline-none px-3 py-1 w-full rounded text-gray-500 cursor-not-allowed" autocomplete="off" readonly data-register-user-kode_pegawai>
        <p class="text-sm text-red-500 ml-4 italic" data-error-field="kode_pegawai"></p>
      </div>
    </div>

    <div class="flex items-start mt-4">
      <label for="role" class="w-50 block pt-1">Role</label>
      <span class="mr-2 pt-1">:</span>

      <div class="flex-1">
        <select name="role" id="role" class="w-full border border-gray-300 px-2 py-1 cursor-pointer rounded" data-register-user-role>
          <option value="">--Pilih Role--</option>
          <option value="admin" <?= ($user['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
          <option value="kepala_sekolah" <?= ($user['role'] ?? '') === 'kepala_sekolah' ? 'selected' : '' ?>>Kepala Sekolah</option>
          <option value="bendahara" <?= ($user['role'] ?? '') === 'bendahara' ? 'selected' : '' ?>>Bendahara</option>
          <option value="tu" <?= ($user['role'] ?? '') === 'tu' ? 'selected' : '' ?>>TU</option>
          <option value="guru" <?= ($user['role'] ?? '') === 'guru' ? 'selected' : '' ?>>Guru</option>
          <option value="pegawai" <?= ($user['role'] ?? '') === 'pegawai' ? 'selected' : '' ?>>Pegawai</option>
          <option value="siswa" <?= ($user['role'] ?? '') === 'siswa' ? 'selected' : '' ?>>Siswa</option>
        </select>
        <p class="text-sm text-red-500 ml-4 italic" data-error-field="role"></p>
      </div>
    </div>

    <div class="flex items-start mt-4">
      <label for="jabatan" class="w-50 block pt-1">Jabatan</label>
      <span class="mr-2 pt-1">:</span>

      <div class="flex-1">
        <select name="jabatan" id="jabatan" class="w-full border border-gray-300 px-2 py-1 cursor-pointer rounded" data-register-user-jabatan>
          <option value="">--Pilih jabatan--</option>
          <option value="admin" <?= ($user['jabatan'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
          <option value="kepala_sekolah" <?= ($user['jabatan'] ?? '') === 'kepala_sekolah' ? 'selected' : '' ?>>Kepala Sekolah</option>
          <option value="wakil_kepala_sekolah" <?= ($user['jabatan'] ?? '') === 'wakil_kepala_sekolah' ? 'selected' : '' ?>>Wakil Kepala Sekolah</option>
          <option value="bendahara" <?= ($user['jabatan'] ?? '') === 'bendahara' ? 'selected' : '' ?>>Bendahara</option>
          <option value="tu" <?= ($user['jabatan'] ?? '') === 'tu' ? 'selected' : '' ?>>TU</option>
          <option value="guru" <?= ($user['jabatan'] ?? '') === 'guru' ? 'selected' : '' ?>>Guru</option>
          <option value="satpam" <?= ($user['jabatan'] ?? '') === 'satpam' ? 'selected' : '' ?>>Satpam</option>
          <option value="petugas_kebersihan" <?= ($user['jabatan'] ?? '') === 'petugas_kebersihan' ? 'selected' : '' ?>>Petugas Kebersihan</option>
        </select>
        <p class="text-sm text-red-500 ml-4 italic" data-error-field="jabatan"></p>
      </div>
    </div>

    <div class="flex items-start mt-4">
      <label for="nik" class="w-50 block pt-1">NIK</label>
      <span class="mr-2 pt-1">:</span>

      <div class="flex-1">
        <input type="text" id="nik" name="nik" value="<?= ($user['nik'] ?? '') ?>" placeholder="NIK..." class="border border-gray-300 focus:outline-none px-3 py-1 w-full rounded" autocomplete="off" data-register-user-nik>
        <p class="text-sm text-red-500 ml-4 italic" data-error-field="nik"></p>
      </div>
    </div>

    <div class="flex items-start mt-4">
      <label for="jenis_kelamin" class="w-50 block pt-1">Jenis Kelamin</label>
      <span class="mr-2 pt-1">:</span>

      <div class="flex-1">
        <select name="jenis_kelamin" id="jenis_kelamin" class="w-full border border-gray-300 px-2 py-1 cursor-pointer rounded" data-register-user-jenis_kelamin>
          <option value="">--Pilih Jenis Kelamin--</option>
          <option value="L" <?= ($user['jenis_kelamin'] ?? '') === "L" ? 'selected' : '' ?>>L</option>
          <option value="P" <?= ($user['jenis_kelamin'] ?? '') === "P" ? 'selected' : '' ?>>P</option>
        </select>
        <p class="text-sm text-red-500 ml-4 italic" data-error-field="jenis_kelamin"></p>
      </div>
    </div>

    <div class="flex items-start mt-4">
      <label for="tempat_lahir" class="w-50 block pt-1">Tempat Lahir</label>
      <span class="mr-2 pt-1">:</span>

      <div class="flex-1">
        <input type="text" id="tempat_lahir" name="tempat_lahir" value="<?= ($user['tempat_lahir'] ?? '') ?>" placeholder="Tempat Lahir..." class="border border-gray-300 focus:outline-none px-3 py-1 w-full rounded" autocomplete="off" data-register-user-tempat_lahir>
        <p class="text-sm text-red-500 ml-4 italic" data-error-field="tempat_lahir"></p>
      </div>
    </div>

    <div class="flex items-start mt-4">
      <label for="tanggal_lahir" class="w-50 block pt-1">Tanggal Lahir</label>
      <span class="mr-2 pt-1">:</span>

      <div class="flex-1">
        <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="<?= ($user['tanggal_lahir'] ?? '') ?>" placeholder="Tanggal Lahir..." class="border border-gray-300 focus:outline-none px-3 py-1 w-full rounded" autocomplete="off" data-register-user-tanggal_lahir>
        <p class="text-sm text-red-500 ml-4 italic" data-error-field="tanggal_lahir"></p>
      </div>
    </div>

    <div class="flex items-start mt-4">
      <label for="alamat" class="w-50 block pt-1">Alamat</label>
      <span class="mr-2 pt-1">:</span>

      <div class="flex-1">
        <textarea name="alamat" id="alamat" placeholder="Alamat..." class="border border-gray-300 rounded w-full px-2 py-1 focus:outline-none h-25" data-register-user-alamat><?= htmlspecialchars($user['alamat'] ?? '') ?></textarea>
        <p class="text-sm text-red-500 ml-4 italic" data-error-field="alamat"></p>
      </div>
    </div>

    <div class="flex items-start mt-4">
      <label for="no_hp" class="w-50 block pt-1">No HP</label>
      <span class="mr-2 pt-1">:</span>

      <div class="flex-1">
        <input type="text" id="no_hp" name="no_hp" value="<?= ($user['no_hp'] ?? '') ?>" placeholder="No HP..." class="border border-gray-300 focus:outline-none px-3 py-1 w-full rounded" autocomplete="off" data-register-user-no_hp>
        <p class="text-sm text-red-500 ml-4 italic" data-error-field="no_hp"></p>
      </div>
    </div>

    <div class="flex items-start mt-4">
      <label for="email" class="w-50 block pt-1">Email</label>
      <span class="mr-2 pt-1">:</span>

      <div class="flex-1">
        <input type="email" id="email" name="email" value="<?= ($user['email'] ?? '') ?>" placeholder="Email..." class="border border-gray-300 focus:outline-none px-3 py-1 w-full rounded" autocomplete="off" data-register-user-email>
        <p class="text-sm text-red-500 ml-4 italic" data-error-field="email"></p>
      </div>
    </div>

    <div class="flex items-start mt-4">
      <label for="email" class="w-50 block pt-1">Avatar</label>
      <span class="mr-2 pt-1">:</span>

      <div class="flex-1" image-wrapper>
        <div class="flex flex-col">
          <input type="file" id="avatar" name="avatar" class="border cursor-pointer hover:bg-gray-100 border-gray-300 focus:outline-none px-3 py-1 w-full rounded" data-register-user-avatar data-image-input>
          <p class="text-sm text-red-500 ml-4 italic" data-error-field="avatar"></p>
        </div>

        <span class="inline-block italic mt-1 text-gray-500 text-sm">Preview :</span>

        <div class="mt-2">
          <img src="<?= BASE_URL . '/assets/images/' . (!empty($user['avatar']) ? 'users/avatar/' . $user['avatar'] : 'img-default.png') ?>" class="w-60 h-80 object-cover rounded border" alt="Avatar user" data-image-preview>
        </div>
      </div>
    </div>

    <div class="flex items-center justify-center mt-6 mb-8">
      <button type="submit" class="px-4 py-2 rounded text-white cursor-pointer bg-red-500 hover:bg-red-600" data-action="submit-register-user">
        Simpan
      </button>
    </div>

  </form>
</div>