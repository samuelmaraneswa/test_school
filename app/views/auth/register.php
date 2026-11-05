<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>

  <!-- tailwind -->
  <link rel="stylesheet" href="/test_school/public/assets/css/output.css">
</head>

<body>
  <div class="flex items-center justify-center mt-10">
    <div class="bg-white rounded overflow-hidden shadow w-100">
      <!-- top -->
      <div class="p-4 bg-red-500 font-semibold text-white text-lg border-b border-gray-300">Register</div>

      <!-- body -->
      <div class="pt-3">
        <div class="p-4 flex items-start gap-2">
          <label for="name" class="inline-block w-25 shrink-0">Name</label>
          <span>:</span>
          <div class="flex flex-col flex-1">
            <input type="text" name="name" placeholder="Name.." class="border border-gray-300 py-1 px-2 focus:outline-none rounded" autocomplete="off" data-register-name>
            <span data-error-name class="hidden text-red-600 text-sm"></span>
          </div>
        </div>
        
        <div class="p-4 flex items-start gap-2">
          <label for="password" class="inline-block w-25 shrink-0">Password</label>
          <span>:</span>
          <div class="flex flex-col flex-1">
            <input type="password" name="password" placeholder="Password.." class="border border-gray-300 py-1 px-2 focus:outline-none rounded" autocomplete="off" data-register-name>
            <span data-error-password class="hidden text-red-600 text-sm"></span>
          </div>
        </div>

        <div class="flex items-center flex-col my-4 space-y-2">
          <button class="bg-red-500 py-1 px-2 hover:bg-red-600 cursor-pointer text-white rounded">Register</button>
          <span class="text-sm">Already have an account? <a href="<?= BASE_URL ?>/auth/login" class="underline hover:text-blue-500">Login</a></span>
        </div>
      </div>
    </div>
  </div>
</body>

</html>