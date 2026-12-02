<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta
      name="viewport"
      content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0"
    />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Masuk | Simaset Manajemen Aset</title>
    <meta name="csrf-name" content="<?= $this->security->get_csrf_token_name() ?>" />
    <meta name="csrf-hash" content="<?= $this->security->get_csrf_hash() ?>" />
    <link rel="icon" href="<?= base_url('assets/images/favicon.ico') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>" />
    <script defer src="<?= base_url('assets/js/bundle.js') ?>"></script>
  </head>
  <body
    x-data="{ page: 'login', 'loaded': true, 'darkMode': false, 'stickyMenu': false, 'sidebarToggle': false, 'scrollTop': false }"
    x-init="
         darkMode = JSON.parse(localStorage.getItem('darkMode')) ?? false;
         $watch('darkMode', value => localStorage.setItem('darkMode', JSON.stringify(value)))"
    :class="{'dark bg-gray-900': darkMode === true}"
  >
    <!-- ===== Preloader Start ===== -->
    <div
  x-show="loaded"
  x-init="window.addEventListener('DOMContentLoaded', () => {setTimeout(() => loaded = false, 500)})"
  class="fixed top-0 left-0 z-999999 flex h-screen w-screen items-center justify-center bg-white dark:bg-black"
>
  <div
    class="border-brand-500 h-16 w-16 animate-spin rounded-full border-4 border-solid border-t-transparent"
  ></div>
</div>

    <!-- ===== Preloader End ===== -->

    <!-- ===== Page Wrapper Start ===== -->
    <div class="relative z-1 min-h-screen bg-gray-50 dark:bg-gray-900">
      <div
        class="relative flex min-h-screen w-full flex-col sm:p-0 lg:flex-row dark:bg-gray-900"
      >
        <!-- Login form -->
        <div class="order-2 flex w-full flex-1 flex-col bg-gradient-to-br from-blue-light-25 via-white to-gray-50 px-6 dark:from-gray-900 dark:via-gray-900 dark:to-gray-900 lg:order-2 lg:w-1/2 lg:px-12 xl:px-16">
          <div
            class="mx-auto flex w-full max-w-md flex-1 flex-col justify-center py-8 sm:py-14"
          >
            <div class="mb-8 lg:hidden">
              <a href="<?= site_url('login') ?>" class="mb-5 inline-flex items-center gap-3">
                <img src="<?= base_url('assets/images/logo/logo-icon.svg') ?>" alt="" class="h-10 w-10" />
                <span class="text-xl font-bold tracking-tight text-gray-800 dark:text-white">Sima<span class="text-brand-500">set</span></span>
              </a>
              <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-brand-950 via-indigo-950 to-blue-light-950 px-5 py-4 shadow-lg shadow-brand-950/15">
                <div class="absolute -right-4 -top-10 h-28 w-28 rounded-full border border-white/10"></div>
                <div class="absolute -right-1 -top-7 h-20 w-20 rounded-full border border-white/10"></div>
                <div class="relative flex items-center gap-3">
                  <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/10 text-blue-light-200">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                      <path d="M3.75 9.75 12 4.5l8.25 5.25v9A1.5 1.5 0 0 1 18.75 20.25h-13.5A1.5 1.5 0 0 1 3.75 18.75v-9Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                      <path d="M9 20.25v-6h6v6" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                    </svg>
                  </span>
                  <div>
                    <p class="text-sm font-semibold text-white">Satu sistem. Semua aset.</p>
                    <p class="mt-0.5 text-xs text-blue-light-100/70">Inventaris lebih tertata dan terpantau.</p>
                  </div>
                </div>
              </div>
            </div>
            <div>
              <div class="mb-5 sm:mb-8">
                <p class="mb-2 text-xs font-semibold uppercase tracking-[0.16em] text-brand-500">Portal manajemen aset</p>
                <h1
                  class="text-title-sm sm:text-title-md mb-2 font-semibold tracking-tight text-gray-800 dark:text-white/90"
                >
                  Masuk ke akun Anda
                </h1>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                  Kelola inventaris, lokasi, dan kondisi aset dengan lebih mudah.
                </p>
              </div>
              <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-xl shadow-brand-950/[0.06] sm:rounded-3xl sm:p-8 dark:border-gray-800 dark:bg-gray-900 dark:shadow-black/20">
                <?php if ($this->session->flashdata('login_error')): ?>
                <div class="mb-5 rounded-lg border border-error-500 bg-error-50 p-3 text-sm text-error-600 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-500">
                  <?= html_escape($this->session->flashdata('login_error')) ?>
                </div>
                <?php endif; ?>
                <form action="<?= site_url('login/process') ?>" method="post" id="login-form" autocomplete="on">
                  <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>" />
                  <div class="space-y-5">
                    <!-- Email -->
                    <div>
                      <label
                        class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400"
                      >
                        Email<span class="text-error-500">*</span>
                      </label>
                      <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="admin@example.com" value="<?= html_escape($old_email ?? '') ?>" required autofocus
                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                      />
                    </div>
                    <!-- Password -->
                    <div>
                      <label
                        class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400"
                      >
                        Password<span class="text-error-500">*</span>
                      </label>
                      <div x-data="{ showPassword: false }" class="relative">
                        <input
                          :type="showPassword ? 'text' : 'password'"
                          name="password" id="password" placeholder="Masukkan password" required
                          class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent py-2.5 ps-4 pe-11 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                        />
                        <span
                          @click="showPassword = !showPassword"
                          class="absolute top-1/2 right-4 z-30 -translate-y-1/2 cursor-pointer text-gray-500 rtl:right-auto rtl:left-4 dark:text-gray-400"
                        >
                          <svg
                            x-show="!showPassword"
                            class="fill-current"
                            width="20"
                            height="20"
                            viewBox="0 0 20 20"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                          >
                            <path
                              fill-rule="evenodd"
                              clip-rule="evenodd"
                              d="M10.0002 13.8619C7.23361 13.8619 4.86803 12.1372 3.92328 9.70241C4.86804 7.26761 7.23361 5.54297 10.0002 5.54297C12.7667 5.54297 15.1323 7.26762 16.0771 9.70243C15.1323 12.1372 12.7667 13.8619 10.0002 13.8619ZM10.0002 4.04297C6.48191 4.04297 3.49489 6.30917 2.4155 9.4593C2.3615 9.61687 2.3615 9.78794 2.41549 9.94552C3.49488 13.0957 6.48191 15.3619 10.0002 15.3619C13.5184 15.3619 16.5055 13.0957 17.5849 9.94555C17.6389 9.78797 17.6389 9.6169 17.5849 9.45932C16.5055 6.30919 13.5184 4.04297 10.0002 4.04297ZM9.99151 7.84413C8.96527 7.84413 8.13333 8.67606 8.13333 9.70231C8.13333 10.7286 8.96527 11.5605 9.99151 11.5605H10.0064C11.0326 11.5605 11.8646 10.7286 11.8646 9.70231C11.8646 8.67606 11.0326 7.84413 10.0064 7.84413H9.99151Z"
                              fill="#98A2B3"
                            />
                          </svg>
                          <svg
                            x-show="showPassword"
                            class="fill-current"
                            width="20"
                            height="20"
                            viewBox="0 0 20 20"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                          >
                            <path
                              fill-rule="evenodd"
                              clip-rule="evenodd"
                              d="M4.63803 3.57709C4.34513 3.2842 3.87026 3.2842 3.57737 3.57709C3.28447 3.86999 3.28447 4.34486 3.57737 4.63775L4.85323 5.91362C3.74609 6.84199 2.89363 8.06395 2.4155 9.45936C2.3615 9.61694 2.3615 9.78801 2.41549 9.94558C3.49488 13.0957 6.48191 15.3619 10.0002 15.3619C11.255 15.3619 12.4422 15.0737 13.4994 14.5598L15.3625 16.4229C15.6554 16.7158 16.1302 16.7158 16.4231 16.4229C16.716 16.13 16.716 15.6551 16.4231 15.3622L4.63803 3.57709ZM12.3608 13.4212L10.4475 11.5079C10.3061 11.5423 10.1584 11.5606 10.0064 11.5606H9.99151C8.96527 11.5606 8.13333 10.7286 8.13333 9.70237C8.13333 9.5461 8.15262 9.39434 8.18895 9.24933L5.91885 6.97923C5.03505 7.69015 4.34057 8.62704 3.92328 9.70247C4.86803 12.1373 7.23361 13.8619 10.0002 13.8619C10.8326 13.8619 11.6287 13.7058 12.3608 13.4212ZM16.0771 9.70249C15.7843 10.4569 15.3552 11.1432 14.8199 11.7311L15.8813 12.7925C16.6329 11.9813 17.2187 11.0143 17.5849 9.94561C17.6389 9.78803 17.6389 9.61696 17.5849 9.45938C16.5055 6.30925 13.5184 4.04303 10.0002 4.04303C9.13525 4.04303 8.30244 4.17999 7.52218 4.43338L8.75139 5.66259C9.1556 5.58413 9.57311 5.54303 10.0002 5.54303C12.7667 5.54303 15.1323 7.26768 16.0771 9.70249Z"
                              fill="#98A2B3"
                            />
                          </svg>
                        </span>
                      </div>
                    </div>
                    <!-- Button -->
                    <div>
                      <button
                        type="submit"
                        class="bg-brand-500 shadow-theme-xs hover:bg-brand-600 flex w-full items-center justify-center rounded-lg px-4 py-3 text-sm font-medium text-white transition"
                      >
                        Masuk
                      </button>
                    </div>
                  </div>
                </form>
                <div class="mt-5 flex items-center justify-center gap-2 text-xs text-gray-400 dark:text-gray-500">
                  <svg class="h-4 w-4 text-emerald-500" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="M10 2.5 4 5v4.3c0 3.7 2.5 6.4 6 8.2 3.5-1.8 6-4.5 6-8.2V5l-6-2.5Z" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/>
                    <path d="m7.5 9.8 1.7 1.7 3.4-3.6" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
                  Akses aman untuk data aset organisasi
                </div>
              </div>
            </div>
          </div>
        </div>

        <div
          class="order-1 relative hidden min-h-screen w-full items-center overflow-hidden bg-slate-950 px-12 py-16 lg:flex lg:w-1/2 lg:px-16 xl:px-24"
        >
          <img
            src="<?= base_url('assets/images/login/asset-warehouse.svg') ?>"
            alt=""
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 h-full w-full object-cover opacity-100"
          />
          <div class="pointer-events-none absolute inset-0 z-[1] bg-gradient-to-r from-slate-950/80 via-slate-950/45 to-slate-950/15"></div>
          <div class="pointer-events-none absolute -right-36 -top-32 z-[2] h-96 w-96 rounded-full border border-white/10"></div>
          <div class="pointer-events-none absolute -right-16 -top-12 z-[2] h-72 w-72 rounded-full border border-white/10"></div>
          <div class="pointer-events-none absolute -bottom-48 -left-40 z-[2] h-[28rem] w-[28rem] rounded-full bg-blue-light-500/10 blur-3xl"></div>
          <div class="relative z-10 mx-auto w-full max-w-xl">
            <a href="<?= site_url('login') ?>" class="mb-16 inline-flex items-center gap-3">
              <img src="<?= base_url('assets/images/logo/logo-icon.svg') ?>" alt="" class="h-11 w-11" />
              <span class="text-2xl font-bold tracking-tight text-white">Sima<span class="text-blue-light-300">set</span></span>
            </a>

            <div class="mb-10">
              <span class="mb-4 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-medium tracking-wide text-blue-light-200">
                <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                SISTEM INFORMASI MANAJEMEN ASET
              </span>
              <h2 class="max-w-lg text-3xl font-semibold leading-tight tracking-tight text-white xl:text-4xl">
                Kendalikan aset, <span class="text-blue-light-300">bangun pengelolaan</span> yang lebih baik.
              </h2>
              <p class="mt-4 max-w-md text-sm leading-6 text-blue-light-100/75">
                Pantau data inventaris, lokasi, kondisi, dan riwayat aset dalam satu sistem yang terintegrasi.
              </p>
            </div>

            <div class="rounded-2xl border border-white/15 bg-white/[0.08] p-5 shadow-2xl shadow-black/20 backdrop-blur-sm">
              <div class="mb-5 flex items-center justify-between">
                <div>
                  <p class="text-xs font-medium text-blue-light-100/70">RINGKASAN INVENTARIS</p>
                  <p class="mt-1 text-sm font-semibold text-white">Ikhtisar aset</p>
                </div>
                <span class="rounded-lg border border-white/10 bg-white/10 p-2 text-blue-light-200">
                  <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M3.75 9.75 12 4.5l8.25 5.25v9A1.5 1.5 0 0 1 18.75 20.25h-13.5A1.5 1.5 0 0 1 3.75 18.75v-9Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                    <path d="M9 20.25v-6h6v6M3.75 9.75 12 15l8.25-5.25" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                  </svg>
                </span>
              </div>

              <div class="grid grid-cols-2 gap-3">
                <div class="rounded-xl border border-white/10 bg-slate-950/25 p-4">
                  <p class="text-xs text-blue-light-100/65">Total aset</p>
                  <div class="mt-2 flex items-end justify-between">
                    <span class="text-2xl font-semibold text-white">Terdata</span>
                    <span class="mb-1 rounded-full bg-emerald-400/15 px-2 py-1 text-[10px] font-medium text-emerald-300">Inventaris</span>
                  </div>
                </div>
                <div class="rounded-xl border border-white/10 bg-slate-950/25 p-4">
                  <p class="text-xs text-blue-light-100/65">Informasi aset</p>
                  <div class="mt-2 flex items-center gap-2">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-light-400/15 text-blue-light-200">
                      <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="M3 5.5h14M5.5 3v5M14.5 3v5M4 9h12v7.5H4V9Z" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                      </svg>
                    </span>
                    <span class="text-xs font-medium text-white">Lokasi &amp; kondisi</span>
                  </div>
                </div>
              </div>

              <div class="mt-3 flex items-center gap-3 rounded-xl border border-white/10 bg-slate-950/25 px-4 py-3">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-400/15 text-amber-300">
                  <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M4.5 19.5h15M6 19.5V9l6-4.5L18 9v10.5M9 19.5v-6h6v6M4.5 9h15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
                </span>
                <div>
                  <p class="text-xs font-medium text-white">Satu pusat kendali aset</p>
                  <p class="mt-0.5 text-[11px] text-blue-light-100/60">Data lebih tertata, keputusan lebih tepat.</p>
                </div>
                <svg class="ml-auto h-4 w-4 text-blue-light-100/50" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                  <path d="m7.5 4.5 5.5 5.5-5.5 5.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </div>
            </div>

            <p class="mt-8 text-xs text-blue-light-100/50">Sistem terintegrasi untuk pengelolaan aset yang transparan dan akuntabel.</p>
          </div>
        </div>
        <!-- Toggler -->
        <div class="fixed right-6 bottom-6 z-50 rtl:right-auto rtl:left-6">
          <button
            class="bg-brand-500 hover:bg-brand-600 inline-flex size-14 items-center justify-center rounded-full text-white transition-colors"
            @click.prevent="darkMode = !darkMode; document.documentElement.classList.toggle('dark', darkMode)"
          >
            <svg
              class="hidden fill-current dark:block"
              width="20"
              height="20"
              viewBox="0 0 20 20"
              fill="none"
              xmlns="http://www.w3.org/2000/svg"
            >
              <path
                fill-rule="evenodd"
                clip-rule="evenodd"
                d="M9.99998 1.5415C10.4142 1.5415 10.75 1.87729 10.75 2.2915V3.5415C10.75 3.95572 10.4142 4.2915 9.99998 4.2915C9.58577 4.2915 9.24998 3.95572 9.24998 3.5415V2.2915C9.24998 1.87729 9.58577 1.5415 9.99998 1.5415ZM10.0009 6.79327C8.22978 6.79327 6.79402 8.22904 6.79402 10.0001C6.79402 11.7712 8.22978 13.207 10.0009 13.207C11.772 13.207 13.2078 11.7712 13.2078 10.0001C13.2078 8.22904 11.772 6.79327 10.0009 6.79327ZM5.29402 10.0001C5.29402 7.40061 7.40135 5.29327 10.0009 5.29327C12.6004 5.29327 14.7078 7.40061 14.7078 10.0001C14.7078 12.5997 12.6004 14.707 10.0009 14.707C7.40135 14.707 5.29402 12.5997 5.29402 10.0001ZM15.9813 5.08035C16.2742 4.78746 16.2742 4.31258 15.9813 4.01969C15.6884 3.7268 15.2135 3.7268 14.9207 4.01969L14.0368 4.90357C13.7439 5.19647 13.7439 5.67134 14.0368 5.96423C14.3297 6.25713 14.8045 6.25713 15.0974 5.96423L15.9813 5.08035ZM18.4577 10.0001C18.4577 10.4143 18.1219 10.7501 17.7077 10.7501H16.4577C16.0435 10.7501 15.7077 10.4143 15.7077 10.0001C15.7077 9.58592 16.0435 9.25013 16.4577 9.25013H17.7077C18.1219 9.25013 18.4577 9.58592 18.4577 10.0001ZM14.9207 15.9806C15.2135 16.2735 15.6884 16.2735 15.9813 15.9806C16.2742 15.6877 16.2742 15.2128 15.9813 14.9199L15.0974 14.036C14.8045 13.7431 14.3297 13.7431 14.0368 14.036C13.7439 14.3289 13.7439 14.8038 14.0368 15.0967L14.9207 15.9806ZM9.99998 15.7088C10.4142 15.7088 10.75 16.0445 10.75 16.4588V17.7088C10.75 18.123 10.4142 18.4588 9.99998 18.4588C9.58577 18.4588 9.24998 18.123 9.24998 17.7088V16.4588C9.24998 16.0445 9.58577 15.7088 9.99998 15.7088ZM5.96356 15.0972C6.25646 14.8043 6.25646 14.3295 5.96356 14.0366C5.67067 13.7437 5.1958 13.7437 4.9029 14.0366L4.01902 14.9204C3.72613 15.2133 3.72613 15.6882 4.01902 15.9811C4.31191 16.274 4.78679 16.274 5.07968 15.9811L5.96356 15.0972ZM4.29224 10.0001C4.29224 10.4143 3.95645 10.7501 3.54224 10.7501H2.29224C1.87802 10.7501 1.54224 10.4143 1.54224 10.0001C1.54224 9.58592 1.87802 9.25013 2.29224 9.25013H3.54224C3.95645 9.25013 4.29224 9.58592 4.29224 10.0001ZM4.9029 5.9637C5.1958 6.25659 5.67067 6.25659 5.96356 5.9637C6.25646 5.6708 6.25646 5.19593 5.96356 4.90303L5.07968 4.01915C4.78679 3.72626 4.31191 3.72626 4.01902 4.01915C3.72613 4.31204 3.72613 4.78692 4.01902 5.07981L4.9029 5.9637Z"
                fill=""
              />
            </svg>
            <svg
              class="fill-current dark:hidden"
              width="20"
              height="20"
              viewBox="0 0 20 20"
              fill="none"
              xmlns="http://www.w3.org/2000/svg"
            >
              <path
                d="M17.4547 11.97L18.1799 12.1611C18.265 11.8383 18.1265 11.4982 17.8401 11.3266C17.5538 11.1551 17.1885 11.1934 16.944 11.4207L17.4547 11.97ZM8.0306 2.5459L8.57989 3.05657C8.80718 2.81209 8.84554 2.44682 8.67398 2.16046C8.50243 1.8741 8.16227 1.73559 7.83948 1.82066L8.0306 2.5459ZM12.9154 13.0035C9.64678 13.0035 6.99707 10.3538 6.99707 7.08524H5.49707C5.49707 11.1823 8.81835 14.5035 12.9154 14.5035V13.0035ZM16.944 11.4207C15.8869 12.4035 14.4721 13.0035 12.9154 13.0035V14.5035C14.8657 14.5035 16.6418 13.7499 17.9654 12.5193L16.944 11.4207ZM16.7295 11.7789C15.9437 14.7607 13.2277 16.9586 10.0003 16.9586V18.4586C13.9257 18.4586 17.2249 15.7853 18.1799 12.1611L16.7295 11.7789ZM10.0003 16.9586C6.15734 16.9586 3.04199 13.8433 3.04199 10.0003H1.54199C1.54199 14.6717 5.32892 18.4586 10.0003 18.4586V16.9586ZM3.04199 10.0003C3.04199 6.77289 5.23988 4.05695 8.22173 3.27114L7.83948 1.82066C4.21532 2.77574 1.54199 6.07486 1.54199 10.0003H3.04199ZM6.99707 7.08524C6.99707 5.52854 7.5971 4.11366 8.57989 3.05657L7.48132 2.03522C6.25073 3.35885 5.49707 5.13487 5.49707 7.08524H6.99707Z"
                fill=""
              />
            </svg>
          </button>
        </div>
      </div>
    </div>
    <!-- ===== Page Wrapper End ===== -->
  </body>
</html>
