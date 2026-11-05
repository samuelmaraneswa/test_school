<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>

  <!-- tailwind -->
  <link rel="stylesheet" href="/test_school/public/assets/css/output.css">

  <!-- font awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
  <header class="bg-red-600 text-white">

    <!-- web -->
    <div class="hidden md:flex items-center justify-between pr-2 pl-5 py-1">
      <!-- kiri -->
      <div class="w-50">
        <a href="<?= BASE_URL ?>" class="flex items-center gap-3">
          <img src="<?= BASE_URL ?>/assets/images/logo.png" alt="" class="w-12.5 h-12.5 bg-white rounded object-contain cursor-pointer">
          <h1 class="text-xl font-semibold">Ansvin School</h1>
        </a>
      </div>

      <!-- tengah -->
      <nav class="flex flex-1 items-center justify-between mx-10 font-semibold">
        <a href="<?= BASE_URL ?>/home" class="px-2 py-1 rounded <?= ($activeMenu ?? '') === 'home' ? 'bg-white text-black' : '' ?>">Home</a>

        <div class="relative group">
          <button class="px-2 py-1  rounded <?= ($activeMenu ?? '') === 'profile' ? 'bg-white text-black' : '' ?>">Profile</button>

          <div class="absolute hidden group-hover:flex bg-white border border-red-600 text-black rounded flex-col font-normal overflow-hidden">
            <a href="<?= BASE_URL ?>/profile/sejarah" class="px-3 py-2 hover:bg-gray-100">Sejarah</a>
            <a href="" class="px-3 py-2 hover:bg-gray-100">Visi Misi</a>
            <a href="" class="whitespace-nowrap px-3 py-2 hover:bg-gray-100">Struktur Organisasi</a>
            <a href="" class=" px-3 py-2 hover:bg-gray-100">Fasilitas</a>
          </div>
        </div>

        <div class="relative group">
          <button>Akademik</button>

          <div class="absolute hidden group-hover:flex bg-white border border-red-600 text-black rounded flex-col font-normal overflow-hidden">
            <a href="" class="px-3 py-2 hover:bg-gray-100 whitespace-nowrap">Guru dan Staff</a>
            <a href="" class="px-3 py-2 hover:bg-gray-100">Kurikulum</a>
          </div>
        </div>

        <div class="relative group">
          <button>Informasi</button>

          <div class="absolute hidden group-hover:flex bg-white border border-red-600 text-black rounded flex-col font-normal overflow-hidden">
            <a href="" class="px-3 py-2 hover:bg-gray-100">Pendaftaran</a>
            <a href="" class="px-3 py-2 hover:bg-gray-100">Artikel</a>
            <a href="" class="px-3 py-2 hover:bg-gray-100">Pengumuman</a>
          </div>
        </div>

        <a href="">Gallery</a>

        <a href="">Ekskul</a>
      </nav>

      <!-- kanan -->
      <div class="w-62.5 flex items-center gap-2">
        <form class="relative flex items-center flex-1" data-search-form="global">
          <input type="text" id="searchInputGlobal" placeholder="Search..." class="w-full text-black focus:outline-none bg-gray-100 px-2 py-1 rounded" autocomplete="off" data-search-input>

          <button class="absolute top-1/2 -translate-y-1/2 text-gray-500 right-1" data-action="submit-global-search">
            <i class="fa-solid fa-magnifying-glass"></i>
          </button>

          <div class="absolute bg-white border border-red-500 top-full right-0 w-125 rounded hidden" data-search-suggestion></div>
        </form>

        <?php if (!isset($_SESSION['user_id'])) : ?>
          <a href="<?= BASE_URL ?>/auth/login">
            <button class=" px-2 py-1 bg-white text-black rounded hover:bg-gray-100 cursor-pointer">Login</button>
          </a> 
        <?php else : ?>
          <div class="relative" data-menu-wrapper>

            <?php if (($authUser['avatar'] ?? '') === 'img-default.png') : ?>
              <img src="<?= BASE_URL ?>/assets/images/<?= ($authUser['avatar'] ?? '') ?>" alt="" class="w-9 h-9 rounded-full bg-white cursor-pointer" data-action="toggle-menu">
            <?php else : ?>
              <img src="<?= BASE_URL ?>/assets/uploads/avatars/<?= ($authUser['avatar'] ?? '') ?>" alt="" class="cursor-pointer" data-action="toggle-menu">
            <?php endif ?>

            <div class="hidden absolute right-0 shadow border border-gray-300 rounded overflow-hidden w-35 bg-white text-black" data-menu>
              <a href="<?= BASE_URL ?>/admin/dashboard" class="block px-4 py-2 border-b border-gray-300 hover:bg-gray-100">Dashboard</a>
              <a href="" class="block px-4 py-2 border-b border-gray-300 hover:bg-gray-100">Profile</a>

              <form action="<?= BASE_URL ?>/auth/logout" method="POST">
                <button type="submit" class="block px-4 py-2 w-full text-left cursor-pointer border-b border-gray-300 hover:bg-gray-100">Logout</button>
              </form>
            </div>

          </div>
        <?php endif ?>

      </div>
    </div>

    <!-- mobile -->
    <div class="flex md:hidden items-center justify-between px-3">
      <!-- kiri -->
      <div class="w-50 p-1">
        <a href="<?= BASE_URL ?>" class="flex items-center gap-3">
          <img src="<?= BASE_URL ?>/assets/images/logo.png" alt="" class="w-11 h-11 bg-white rounded-full object-contain cursor-pointer">
          <h1 class="text-lg font-semibold">Ansvin School</h1>
        </a>
      </div>

      <!-- kanan -->
      <div class="flex items-center text-lg gap-2">
        <!-- form search -->
        <div class="">
          <button class="text-white" data-action="toggle-mobile-search">
            <i class="fa-solid fa-magnifying-glass"></i>
          </button>

          <div class="hidden fixed inset-0 bg-white p-4 z-50" data-mobile-search>
            <form action="" class="relative flex items-center gap-2" data-search-form="global">

              <button type="button" class="px-1.5 py-1 bg-gray-200 hover:bg-gray-300 rounded-full text-gray-500" data-action="close-mobile-search">
                <i class="fa-solid fa-arrow-left"></i>
              </button>

              <input type="text" class="bg-gray-200 w-full rounded-full px-4 py-1 focus:outline-none text-black" data-search-input>

              <button type="submit" class="absolute top-1/2 -translate-y-1/2 right-4 text-gray-500" data-action="submit-global-search">
                <i class="fa-solid fa-magnifying-glass"></i>
              </button>

              <div class="" data-search-suggestion></div>
            </form>
          </div>
        </div>

        <!-- hamburger -->
        <div class="relative text-black" data-menu-wrapper>
          <button class="text-white" data-action="toggle-menu">
            <i class="fa-solid fa-bars"></i>
          </button>

          <div class="hidden absolute w-44 bg-white border border-red-500 rounded right-0 top-full shadow-lg z-50 text-[16px]" data-menu>
            <nav class="flex flex-col">
              <a href="" class="px-4 py-2">Home</a>

              <div class="border-t border-red-300" data-submenu-wrapper>
                <button class="w-full flex items-center justify-between px-4 py-2" data-action="toggle-submenu">
                  <span>Profile</span>
                  <i class="fa-solid fa-chevron-down"></i>
                </button>

                <div class="hidden flex-col text-[15px]" data-submenu>
                  <a href="" class="block px-6 py-1 border-t border-gray-300">Sejarah</a>
                  <a href="" class="block px-6 py-1 border-t border-gray-300">Visi Misi</a>
                  <a href="" class="block px-6 py-1 border-t border-gray-300 whitespace-nowrap">Struktur Organisasi</a>
                  <a href="" class="block px-6 py-1 border-t border-gray-300">Fasilitas</a>
                </div>
              </div>

              <div class="border-t border-red-300" data-submenu-wrapper>
                <button class="w-full flex items-center justify-between px-4 py-2" data-action="toggle-submenu">
                  <span>Akademik</span>
                  <i class="fa-solid fa-chevron-down"></i>
                </button>

                <div class="hidden flex-col text-[15px]" data-submenu>
                  <a href="" class="block px-6 py-1 border-t border-gray-300">Guru dan Staff</a>
                  <a href="" class="block px-6 py-1 border-t border-gray-300">Kurikulum</a>
                </div>
              </div>

              <div class="border-t border-red-300" data-submenu-wrapper>
                <button class="w-full flex items-center justify-between px-4 py-2" data-action="toggle-submenu">
                  <span>Informasi</span>
                  <i class="fa-solid fa-chevron-down"></i>
                </button>

                <div class="hidden flex-col text-[15px]" data-submenu>
                  <a href="" class="block px-6 py-1 border-t border-gray-300">Pendaftaran</a>
                  <a href="" class="block px-6 py-1 border-t border-gray-300">Artikel</a>
                  <a href="" class="block px-6 py-1 border-t border-gray-300">Pengumuman</a>
                </div>
              </div>

              <a href="" class="px-4 py-2 border-t border-red-300">Gallery</a>
              <a href="" class="px-4 py-2 border-t border-red-300">Ekskul</a>

              <?php if(!isset($_SESSION['user_id'])) : ?>
                <a href="<?= BASE_URL ?>/auth" class="px-4 py-2 border-t border-red-300">Login</a>
              <?php else : ?>
                <div class="border-t border-red-300" data-submenu-wrapper>
                  <button class="w-full flex items-center justify-between px-4 py-2" data-action="toggle-submenu">
                    <?php if(($authUser['avatar'] ?? '') === 'img-default.png') : ?>
                      <img src="<?= BASE_URL ?>/assets/images/<?= ($authUser['avatar'] ?? '') ?>" alt="" class="h-8 w-8 rounded-full border border-gray-300 bg-gray-100">
                    <?php else : ?>
                      <img src="<?= BASE_URL ?>/assets/uploads/avatars/<?= ($authUser['avatar'] ?? '') ?>" alt="" class="h-8 w-8 rounded-full border border-gray-300 bg-gray-100">
                      <?php endif ?>
                    <i class="fa-solid fa-chevron-down"></i>
                  </button>

                  <div class="hidden flex-col text-[15px]" data-submenu>
                    <a href="<?= BASE_URL ?>/admin/dashboard" class="block px-6 py-1 border-t border-gray-300">Dashboard</a>
                    <a href="" class="block px-6 py-1 border-t border-gray-300">Profile</a>
                    <a href="<?= BASE_URL ?>/auth/logout" class="block px-6 py-1 border-t border-gray-300">Logout</a>
                  </div>
                </div>
              <?php endif ?>
            </nav>
          </div>
        </div>

      </div>
    </div>
  </header>

  <main>