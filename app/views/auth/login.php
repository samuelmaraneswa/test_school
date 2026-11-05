<div class="flex items-center justify-center mt-20 md:mt-30 p-1 md:p-0">
  <div class="bg-white rounded overflow-hidden shadow w-100">

    <!-- top -->
    <div class="p-4 bg-red-500 font-semibold text-white text-lg border-b border-gray-300">Login</div>

    <!-- body -->
    <div class="">
      <form action="" data-form-login>

        <p data-login-error class="text-red-600 text-center mt-4"></p>

        <input type="hidden" name="csrf_token" value="<?= csrf_token(); ?>">

        <div class="p-4 flex items-start gap-2">
          <label for="username" class="inline-block w-25 shrink-0 pt-1">Username</label>
          <span class="pt-1">: </span>

          <div class="flex flex-col flex-1">
            <input type="text" id="username" name="username" placeholder="Username..." class="border border-gray-300 py-1 px-2 focus:outline-none rounded" autocomplete="off" data-login-username>
            <span data-error-field="username" class="text-red-600 text-sm pt-1 italic"></span>
          </div>
        </div>

        <div class="p-4 flex items-start gap-2">
          <label for="password" class="inline-block w-25 shrink-0 pt-1">Password</label>
          <span class="pt-1">: </span>

          <div class="flex flex-col flex-1">
            <input type="password" id="password" name="password" placeholder="Password..." class="border border-gray-300 py-1 px-2 focus:outline-none rounded" autocomplete="off" data-login-password>
            <span data-error-field="password" class="text-red-600 text-sm pt-1 italic"></span>
          </div>
        </div>

        <div class="flex items-center flex-col my-4 space-y-2">
          <button id="btnLogin" type="submit" class="bg-red-500 py-1 px-2 hover:bg-red-600 cursor-pointer text-white rounded">Login</button>
        </div>
      </form>
    </div>
  </div>
</div>