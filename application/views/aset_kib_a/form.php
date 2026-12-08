<?php
  $input_cls  = 'dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30';
  $input_err  = 'dark:bg-dark-900 shadow-theme-xs focus:ring-error-500/10 h-11 w-full rounded-lg border border-error-500 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-error-500 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30';
  $select_cls = 'dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4 py-2.5 pr-11 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30';
  $area_cls   = 'dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30';
  $label_cls  = 'mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400';
  $opt_cls    = 'text-gray-700 dark:bg-gray-900 dark:text-gray-400';
  $err        = '<p class="text-theme-xs mt-1.5 text-error-500" data-error-for="%s">%s</p>';
  $chevron    = '<span class="pointer-events-none absolute top-1/2 right-4 z-30 -translate-y-1/2 text-gray-500 dark:text-gray-400"><svg class="stroke-current" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4.79175 7.39551L10.0001 12.6038L15.2084 7.39551" stroke="" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /></svg></span>';
  $btn_cls   = 'shadow-theme-xs inline-flex items-center justify-center rounded-lg bg-white px-4 py-3 text-sm font-medium text-gray-700 ring-1 ring-gray-300 transition ring-inset hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-400 dark:ring-gray-700 dark:hover:bg-white/3';

  $posted = $this->input->method() === 'post';
  $val = function ($field, $default = '') use ($row, $posted) {
      if ($posted) {
          return set_value($field, '', FALSE);
      }
      if (is_array($row) && isset($row[$field]) && $row[$field] !== null) {
          return $row[$field];
      }
      return $default;
  };
  $bad = function ($field) {
      return (bool) form_error($field);
  };
  $cls = function ($field) use ($input_cls, $input_err, $bad) {
      return $bad($field) ? $input_err : $input_cls;
  };
  $source_type = (string) $val('asset_source_type', 'SIMAS');
  $acquisition_condition = (string) $val('acquisition_condition', 'NEW');
?>

<div x-data="KibAForm()" class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
  <div class="px-5 py-4 sm:px-6 sm:py-5">
    <h3 class="text-base font-medium text-gray-800 dark:text-white/90"><?= $is_edit ? 'Edit Aset Tanah (KIB A)' : 'Tambah Aset Tanah (KIB A)' ?></h3>
    <?php if ($is_edit): ?>
      <p class="text-theme-xs mt-1 text-gray-500 dark:text-gray-400">Kode aset: <?= html_escape($row['asset_code']) ?></p>
    <?php else: ?>
      <p class="text-theme-xs mt-1 text-gray-500 dark:text-gray-400">Kode aset dibuat otomatis saat disimpan.</p>
    <?php endif; ?>
  </div>

  <form action="<?= $action ?>" method="post" id="kib-a-form" x-ref="form" class="form" data-confirm-save novalidate>
    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>" />

    <div class="border-t border-gray-100 p-5 sm:p-6 dark:border-gray-800">
      <div class="grid grid-cols-1 gap-x-6 gap-y-5 lg:grid-cols-2">
        <h4 class="text-sm font-semibold text-gray-800 lg:col-span-2 dark:text-white/90">Identitas Aset</h4>

        <div>
          <label class="<?= $label_cls ?>">Kode Barang (Kode Rekening)<span class="text-error-500">*</span></label>
          <select name="idmaster_product" data-placeholder="Pilih / cari kode barang..." <?= $bad('idmaster_product') ? 'data-invalid="1"' : '' ?> class="<?= $select_cls ?>">
            <option value=""></option>
            <?php foreach ($products as $option): ?>
              <?php
                $text = $option['code'] . ' - ' . $option['name'];
                if (!(int) $option['is_active']) {
                    $text .= ' (nonaktif)';
                }
              ?>
              <option value="<?= (int) $option['id'] ?>" <?= (string) $val('idmaster_product') === (string) $option['id'] ? 'selected' : '' ?>>
                <?= html_escape($text) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <?= sprintf($err, 'idmaster_product', html_escape(strip_tags((string) form_error('idmaster_product')))) ?>
        </div>

        <div>
          <label class="<?= $label_cls ?>">Deskripsi Aset<span class="text-error-500">*</span></label>
          <input type="text" name="asset_name" maxlength="255" value="<?= html_escape($val('asset_name')) ?>" placeholder="Tanah Gedung Utama RS" class="<?= $cls('asset_name') ?>" />
          <?= sprintf($err, 'asset_name', html_escape(strip_tags((string) form_error('asset_name')))) ?>
        </div>

        <div>
          <label class="<?= $label_cls ?>">Pencatatan SIMAS<span class="text-error-500">*</span></label>
          <div class="relative z-20 bg-transparent">
            <select name="asset_source_type" class="<?= $select_cls ?>">
              <?php foreach ($source_types as $key => $text): ?>
                <option value="<?= html_escape($key) ?>" class="<?= $opt_cls ?>" <?= $source_type === (string) $key ? 'selected' : '' ?>>
                  <?= html_escape($text) ?>
                </option>
              <?php endforeach; ?>
            </select>
            <?= $chevron ?>
          </div>
          <?= sprintf($err, 'asset_source_type', html_escape(strip_tags((string) form_error('asset_source_type')))) ?>
        </div>

        <div>
          <label class="<?= $label_cls ?>">Kondisi saat Perolehan<span class="text-error-500">*</span></label>
          <div class="relative z-20 bg-transparent">
            <select name="acquisition_condition" class="<?= $select_cls ?>">
              <?php foreach ($acq_conditions as $key => $text): ?>
                <option value="<?= html_escape($key) ?>" class="<?= $opt_cls ?>" <?= $acquisition_condition === (string) $key ? 'selected' : '' ?>>
                  <?= html_escape($text) ?>
                </option>
              <?php endforeach; ?>
            </select>
            <?= $chevron ?>
          </div>
          <?= sprintf($err, 'acquisition_condition', html_escape(strip_tags((string) form_error('acquisition_condition')))) ?>
        </div>

        <div>
          <label class="<?= $label_cls ?>">Nomor Aset SIMAS</label>
          <input type="text" name="simas_asset_number" maxlength="100" value="<?= html_escape($val('simas_asset_number')) ?>" placeholder="Diisi bila tercatat di SIMAS" class="<?= $cls('simas_asset_number') ?>" />
          <?= sprintf($err, 'simas_asset_number', html_escape(strip_tags((string) form_error('simas_asset_number')))) ?>
        </div>

        <div>
          <label class="<?= $label_cls ?>">Nomor Register SIMAS</label>
          <input type="text" name="simas_register_number" maxlength="100" value="<?= html_escape($val('simas_register_number')) ?>" class="<?= $cls('simas_register_number') ?>" />
          <?= sprintf($err, 'simas_register_number', html_escape(strip_tags((string) form_error('simas_register_number')))) ?>
        </div>

        <h4 class="mt-2 text-sm font-semibold text-gray-800 lg:col-span-2 dark:text-white/90">Perolehan</h4>

        <div>
          <label class="<?= $label_cls ?>">Tanggal Pembukuan / Perolehan<span class="text-error-500">*</span></label>
          <input type="date" name="acquisition_date" value="<?= html_escape($val('acquisition_date')) ?>" class="<?= $cls('acquisition_date') ?>" />
          <?= sprintf($err, 'acquisition_date', html_escape(strip_tags((string) form_error('acquisition_date')))) ?>
        </div>

        <div>
          <label class="<?= $label_cls ?>">Cara Perolehan<span class="text-error-500">*</span></label>
          <select name="idmaster_acquisition_source" data-placeholder="Pilih cara perolehan..." <?= $bad('idmaster_acquisition_source') ? 'data-invalid="1"' : '' ?> class="<?= $select_cls ?>">
            <option value=""></option>
            <?php foreach ($sources as $option): ?>
              <?php $text = $option['name'] . (!(int) $option['is_active'] ? ' (nonaktif)' : ''); ?>
              <option value="<?= (int) $option['id'] ?>" <?= (string) $val('idmaster_acquisition_source') === (string) $option['id'] ? 'selected' : '' ?>>
                <?= html_escape($text) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <?= sprintf($err, 'idmaster_acquisition_source', html_escape(strip_tags((string) form_error('idmaster_acquisition_source')))) ?>
        </div>

        <div>
          <label class="<?= $label_cls ?>">Harga (Rp)<span class="text-error-500">*</span></label>
          <input type="text" inputmode="decimal" data-format-number="2" name="acquisition_value" value="<?= html_escape($val('acquisition_value')) ?>" placeholder="0,00" class="<?= $cls('acquisition_value') ?>" />
          <?= sprintf($err, 'acquisition_value', html_escape(strip_tags((string) form_error('acquisition_value')))) ?>
        </div>

        <h4 class="mt-2 text-sm font-semibold text-gray-800 lg:col-span-2 dark:text-white/90">Data Tanah</h4>

        <div>
          <label class="<?= $label_cls ?>">Luas (m²)<span class="text-error-500">*</span></label>
          <input type="text" inputmode="decimal" data-format-number="2" name="area_m2" value="<?= html_escape($val('area_m2')) ?>" placeholder="1.250,50" class="<?= $cls('area_m2') ?>" />
          <?= sprintf($err, 'area_m2', html_escape(strip_tags((string) form_error('area_m2')))) ?>
        </div>

        <div>
          <label class="<?= $label_cls ?>">Alamat<span class="text-error-500">*</span></label>
          <input type="text" name="address" maxlength="255" value="<?= html_escape($val('address')) ?>" placeholder="Jl. Mawar No. 1" class="<?= $cls('address') ?>" />
          <?= sprintf($err, 'address', html_escape(strip_tags((string) form_error('address')))) ?>
        </div>

        <div>
          <label class="<?= $label_cls ?>">Desa / Kelurahan<span class="text-error-500">*</span></label>
          <input type="text" name="village" maxlength="100" value="<?= html_escape($val('village')) ?>" class="<?= $cls('village') ?>" />
          <?= sprintf($err, 'village', html_escape(strip_tags((string) form_error('village')))) ?>
        </div>

        <div>
          <label class="<?= $label_cls ?>">Kecamatan<span class="text-error-500">*</span></label>
          <input type="text" name="district" maxlength="100" value="<?= html_escape($val('district')) ?>" class="<?= $cls('district') ?>" />
          <?= sprintf($err, 'district', html_escape(strip_tags((string) form_error('district')))) ?>
        </div>

        <div>
          <label class="<?= $label_cls ?>">Kab / Kota<span class="text-error-500">*</span></label>
          <input type="text" name="city" maxlength="100" value="<?= html_escape($val('city')) ?>" class="<?= $cls('city') ?>" />
          <?= sprintf($err, 'city', html_escape(strip_tags((string) form_error('city')))) ?>
        </div>

        <div>
          <label class="<?= $label_cls ?>">Status Hak Tanah<span class="text-error-500">*</span></label>
          <input type="text" name="land_status" maxlength="100" value="<?= html_escape($val('land_status')) ?>" placeholder="Contoh: Hak Pakai" class="<?= $cls('land_status') ?>" />
          <?= sprintf($err, 'land_status', html_escape(strip_tags((string) form_error('land_status')))) ?>
          <datalist id="land-status-list">
            <option value="Hak Pakai"></option>
            <option value="Hak Milik"></option>
            <option value="Hak Guna Bangunan"></option>
            <option value="Hak Pengelolaan"></option>
            <option value="Belum bersertifikat"></option>
          </datalist>
        </div>

        <div>
          <label class="<?= $label_cls ?>">Nomor Hak (No. Sertifikat)</label>
          <input type="text" name="certificate_number" maxlength="100" value="<?= html_escape($val('certificate_number')) ?>" class="<?= $cls('certificate_number') ?>" />
          <?= sprintf($err, 'certificate_number', html_escape(strip_tags((string) form_error('certificate_number')))) ?>
        </div>

        <div>
          <label class="<?= $label_cls ?>">Tanggal Sertifikat</label>
          <input type="date" name="certificate_date" value="<?= html_escape($val('certificate_date')) ?>" class="<?= $cls('certificate_date') ?>" />
          <?= sprintf($err, 'certificate_date', html_escape(strip_tags((string) form_error('certificate_date')))) ?>
        </div>

        <div>
          <label class="<?= $label_cls ?>">Peruntukan (Penggunaan)<span class="text-error-500">*</span></label>
          <input type="text" name="land_usage" maxlength="255" value="<?= html_escape($val('land_usage')) ?>" placeholder="Diisi manual" required class="<?= $cls('land_usage') ?>" />
          <?= sprintf($err, 'land_usage', html_escape(strip_tags((string) form_error('land_usage')))) ?>
        </div>

        <h4 class="mt-2 text-sm font-semibold text-gray-800 lg:col-span-2 dark:text-white/90">Penanggung Jawab & Kondisi</h4>

        <div>
          <label class="<?= $label_cls ?>">Unit Penanggung Jawab<span class="text-error-500">*</span></label>
          <select name="idmaster_unit" data-placeholder="Pilih / cari unit..." <?= $bad('idmaster_unit') ? 'data-invalid="1"' : '' ?> class="<?= $select_cls ?>">
            <option value=""></option>
            <?php foreach ($units as $option): ?>
              <?php $text = $option['code'] . ' - ' . $option['name'] . (!(int) $option['is_active'] ? ' (nonaktif)' : ''); ?>
              <option value="<?= (int) $option['id'] ?>" <?= (string) $val('idmaster_unit') === (string) $option['id'] ? 'selected' : '' ?>>
                <?= html_escape($text) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <?= sprintf($err, 'idmaster_unit', html_escape(strip_tags((string) form_error('idmaster_unit')))) ?>
        </div>

        <div>
          <label class="<?= $label_cls ?>">Kondisi<span class="text-error-500">*</span></label>
          <select name="idmaster_condition" data-placeholder="Pilih kondisi..." <?= $bad('idmaster_condition') ? 'data-invalid="1"' : '' ?> class="<?= $select_cls ?>">
            <option value=""></option>
            <?php foreach ($conditions as $option): ?>
              <?php $text = $option['name'] . (!(int) $option['is_active'] ? ' (nonaktif)' : ''); ?>
              <option value="<?= (int) $option['id'] ?>" <?= (string) $val('idmaster_condition') === (string) $option['id'] ? 'selected' : '' ?>>
                <?= html_escape($text) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <?= sprintf($err, 'idmaster_condition', html_escape(strip_tags((string) form_error('idmaster_condition')))) ?>
        </div>

        <div class="lg:col-span-2">
          <label class="<?= $label_cls ?>">Keterangan</label>
          <textarea name="description_asset" rows="3" maxlength="2000" placeholder="Keterangan (isi manual)..." class="<?= $area_cls ?><?= $bad('description_asset') ? ' border-error-500 dark:border-error-500' : '' ?>"><?= html_escape($val('description_asset')) ?></textarea>
          <?= sprintf($err, 'description_asset', html_escape(strip_tags((string) form_error('description_asset')))) ?>
        </div>

        <div x-data="buildingForm()" data-lat="<?= html_escape($val('latitude')) ?>" data-lng="<?= html_escape($val('longitude')) ?>" class="lg:col-span-2">
          <div class="mb-3 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
              <h4 class="text-sm font-medium text-gray-800 dark:text-white/90">Titik Koordinat</h4>
              <p class="text-theme-xs text-gray-500 dark:text-gray-400">Klik peta untuk menaruh penanda, atau geser penanda untuk memindahkan. Koordinat juga bisa diketik manual.</p>
            </div>
            <div class="flex items-center gap-2">
              <button type="button" @click="locate()" :disabled="locating" class="<?= $btn_cls ?> disabled:cursor-not-allowed disabled:opacity-60">
                <span x-text="locating ? 'Mencari lokasi...' : 'Lokasi saya'"></span>
              </button>
              <button type="button" @click="clearPoint()" class="<?= $btn_cls ?>">Hapus titik</button>
            </div>
          </div>

          <div class="grid grid-cols-1 gap-x-6 gap-y-5 sm:grid-cols-2">
            <div>
              <label class="<?= $label_cls ?>">Latitude<span class="text-error-500">*</span></label>
              <input type="text" inputmode="decimal" name="latitude" x-ref="lat" @change="syncFromInputs()" value="<?= html_escape($val('latitude')) ?>" placeholder="-7.1234567" required class="<?= $cls('latitude') ?>" />
              <?= sprintf($err, 'latitude', html_escape(strip_tags((string) form_error('latitude')))) ?>
            </div>
            <div>
              <label class="<?= $label_cls ?>">Longitude<span class="text-error-500">*</span></label>
              <input type="text" inputmode="decimal" name="longitude" x-ref="lng" @change="syncFromInputs()" value="<?= html_escape($val('longitude')) ?>" placeholder="112.1234567" required class="<?= $cls('longitude') ?>" />
              <?= sprintf($err, 'longitude', html_escape(strip_tags((string) form_error('longitude')))) ?>
            </div>
          </div>

          <div class="relative mt-4 overflow-hidden rounded-xl border border-gray-200 dark:border-gray-800">
            <div x-ref="map" class="isolate z-0 h-96 w-full bg-gray-100 dark:bg-gray-800"></div>
            <div x-show="mapLoading" x-cloak class="absolute inset-0 z-10 flex items-center justify-center gap-3 bg-white/75 text-sm font-medium text-gray-700 dark:bg-gray-900/75 dark:text-gray-200">
              <span class="h-5 w-5 animate-spin rounded-full border-2 border-gray-300 border-t-brand-500"></span>
              Memuat peta...
            </div>
          </div>
          <p x-show="mapError" x-cloak x-text="mapError" class="text-theme-xs mt-2 text-error-500"></p>
        </div>
      </div>

      <div class="mt-6 flex items-center gap-3 lg:justify-end">
        <a href="<?= site_url('aset_kib_a') ?>" data-menu-nav class="<?= $btn_cls ?> w-full sm:w-auto">Batal</a>
        <button type="submit" class="bg-brand-500 shadow-theme-xs hover:bg-brand-600 flex w-full justify-center rounded-lg px-4 py-3 text-sm font-medium text-white transition sm:w-auto">Simpan</button>
      </div>
    </div>
  </form>
</div>
