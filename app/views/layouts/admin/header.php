<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf" content="<?= csrf_token(); ?>">
  <title>Document</title>

  <!-- tailwind -->
  <link rel="stylesheet" href="/test_school/public/assets/css/output.css">

  <!-- font awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
  <div class="fixed top-0 left-0 flex justify-between items-center bg-gray-900 text-white w-full px-3 md:px-4 py-2 z-50">
    <!-- kiri -->
    <div class="flex items-center gap-2 md:gap-3 text-xl md:text-2xl">
      <a href="<?= BASE_URL ?>"><img src="<?= BASE_URL ?>/assets/images/logo.png" alt="" class="h-9 md:w-10 w-9 md:h-10 rounded-full bg-white object-contain md:rounded"></a>

      <a href="<?= BASE_URL ?>/admin" class="text-xl font-semibold" data-action="navigate-admin">Dashboard</a>
    </div>

    <!-- kanan -->
    <div class="flex items-center md:gap-4">

      <div class="flex items-center gap-2 md:gap-3 text-xl md:text-2xl">
        <button><i class="fa-solid fa-bell"></i></button>
        <button><i class="fa-solid fa-comment"></i></button>
      </div>

      <div class="relative text-xl md:hidden ml-3" data-menu-wrapper>
        <button class="" data-action="toggle-menu">
          <i class="fa-solid fa-bars"></i>
        </button>

        <div class="hidden absolute bg-white  rounded text-black border border-gray-500 right-0 w-40 text-[17px]" data-menu>
          <a href="" class="block px-4 py-2 text-black hover:bg-gray-100 border-b border-gray-300">HomePage</a>

          <div class="relative" data-submenu-wrapper>
            <?php if (($authUser['avatar'] ?? '') === 'img-default.png') : ?>
              <button class="flex items-center justify-between w-full px-4 py-2 border-b border-gray-300" data-action="toggle-submenu">
                <img src="<?= BASE_URL ?>/assets/images/<?= ($authUser['avatar'] ?? '') ?>" alt="" class="w-9 h-9 rounded-full bg-gray-200">
                <i class="fa-solid fa-chevron-down"></i>
              </button>
            <?php else: ?>
              <button class="flex items-center justify-between w-full px-4 py-2 border-b border-gray-300" data-action="toggle-submenu">
                <img src="<?= BASE_URL ?>/assets/uploads/avatars/<?= ($authUser['avatar'] ?? '') ?>" alt="" class="w-9 h-9 rounded-full bg-gray-200">
                <i class="fa-solid fa-chevron-down"></i>
              </button>
            <?php endif ?>

            <div class="hidden" data-submenu>
              <a href="" class="block px-6 py-2 border-b border-gray-300">Profile</a>
              <a href="<?= BASE_URL ?>/auth/logout" class="block px-6 py-2 border-b border-gray-300">Logout</a>
            </div>
          </div>
        </div>
      </div>

      <div class="relative" data-menu-wrapper>
        <img src="<?= BASE_URL ?>/assets/images/img-default.png" alt="" class="hidden md:block w-8 md:w-8 h-8 md:h-8 rounded-full cursor-pointer bg-white" data-action="toggle-menu">

        <div class="hidden absolute bg-white border border-black rounded text-black right-0 overflow-hidden w-30" data-menu>
          <a href="<?= BASE_URL ?>" class="block px-4 py-2 border-b border-gray-300 hover:bg-gray-100">HomePage</a>
          <a href="" class="block px-4 py-2 border-b border-gray-300 hover:bg-gray-100">Profile</a>
          <a href="<?= BASE_URL ?>/auth/logout" class="block px-4 py-2 border-b border-gray-300 hover:bg-gray-100">Logout</a>
        </div>
      </div>
    </div>
  </div>

  <div class="flex">
    <!-- sidebar -->
    <?php require_once "../app/views/components/sidebar.php" ?>

    <main data-content="admin" class="flex-1 md:ml-60 mt-13.5">  