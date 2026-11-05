<div class="p-6">
  <!-- header -->
  <div class="flex items-center gap-6">
    <h1 class="text-2xl font-semibold shrink-0">Users</h1>
  </div>

  <div class="overflow-hidden rounded w-full mt-8">
    <h1 class="font-semibold text-lg">Total Users : <?= ($total ?? '') ?></h1>
  </div>

  <div class="mt-10 grid grid-cols-3 gap-6">

    <!-- pegawai -->
    <a href="<?= BASE_URL ?>/admin/pegawai" class="block hover:bg-gray-100 text-[14px]" data-action="navigate-admin">
      <div class="border rounded overflow-hidden shadow border-gray-300 p-4">
        <div class="">
          <h1 class="font-semibold text-xl">Pegawai</h1>
        </div>

        <div class="">
          <h1 class=" text-lg mt-4">Total Pegawai : <?= ($total ?? '') ?></h1>
          <hr class=" border-b border-gray-300 my-2">

          <div class="flex items-center justify-between">
            <span class="text-blue-500 ">View pegawai</span><i class="fa-solid fa-arrow-right text-xs text-blue-500 mt-2"></i>
          </div>
        </div>
      </div>
    </a>
    
    <!-- pegawai -->
    <a href="<?= BASE_URL ?>/admin/pegawai" class="block hover:bg-gray-100 text-[14px]" data-action="navigate-admin">
      <div class="border rounded overflow-hidden shadow border-gray-300 p-4">
        <div class="">
          <h1 class="font-semibold text-xl">Pegawai</h1>
        </div>

        <div class="">
          <h1 class=" text-lg mt-4">Total Pegawai : <?= ($total ?? '') ?></h1>
          <hr class=" border-b border-gray-300 my-2">

          <div class="flex items-center justify-between">
            <span class="text-blue-500 ">View pegawai</span><i class="fa-solid fa-arrow-right text-xs text-blue-500 mt-2"></i>
          </div>
        </div>
      </div>
    </a>

  </div>
</div>