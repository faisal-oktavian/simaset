<?php
$input_cls  = 'dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30';
$input_err  = 'dark:bg-dark-900 shadow-theme-xs focus:ring-error-500/10 h-11 w-full rounded-lg border border-error-500 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-error-500 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30';
$select_cls = 'dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4 py-2.5 pr-11 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30';
$area_cls   = 'dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30';
$label_cls  = 'mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400';
$opt_cls    = 'text-gray-700 dark:bg-gray-900 dark:text-gray-400';
$btn_cls    = 'shadow-theme-xs inline-flex items-center justify-center rounded-lg bg-white px-4 py-3 text-sm font-medium text-gray-700 ring-1 ring-gray-300 transition ring-inset hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-400 dark:ring-gray-700 dark:hover:bg-white/3';
$chevron = '<span class="pointer-events-none absolute top-1/2 right-4 z-30 -translate-y-1/2 text-gray-500 dark:text-gray-400"><svg class="stroke-current" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4.79175 7.39551L10.0001 12.6038L15.2084 7.39551" stroke="" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /></svg></span>';
$err = '<p class="text-theme-xs mt-1.5 text-error-500" data-error-for="%s"></p>';

// nilai: input terakhir (jika form dikirim & validasi gagal) > data record > default
$posted = $this->input->method() === 'post';
$val = function ($field, $default = '') use ($row, $posted) {
    if ($posted) { return set_value($field, '', FALSE); }
    if (is_array($row) && isset($row[$field]) && $row[$field] !== null) { return $row[$field]; }
    return $default;
};
$bad = function ($field) use ($errors) { return isset($errors[$field]); };
$cls = function ($field) use ($input_cls, $input_err, $bad) {
    return $bad($field) ? $input_err : $input_cls;
};

// dropdown select2 (bisa dicari). $list = baris dengan kunci id, code, name, is_active
$select2 = function ($name, $label, $list, $required, $placeholder, $with_code = TRUE) use ($val, $bad, $select_cls, $label_cls, $err) {
    $cur = (string) $val($name);
    $h  = '<div><label class="' . $label_cls . '">' . $label . ($required ? '<span class="text-error-500">*</span>' : '') . '</label>';
    $h .= '<select name="' . $name . '" data-placeholder="' . $placeholder . '" ' . ($bad($name) ? 'data-invalid="1"' : '') . ' class="' . $select_cls . '"><option value=""></option>';
    foreach ($list as $o) {
        $text = ($with_code ? $o['code'] . ' - ' : '') . $o['name'] . ((int) $o['is_active'] ? '' : ' (nonaktif)');
        $h .= '<option value="' . (int) $o['id'] . '"' . ($cur === (string) $o['id'] ? ' selected' : '') . '>' . html_escape($text) . '</option>';
    }
    $h .= '</select>' . sprintf($err, $name) . '</div>';
    return $h;
};

// select biasa (enum)
$enum = function ($name, $label, $options, $default) use ($val, $select_cls, $label_cls, $opt_cls, $chevron, $err) {
    $cur = (string) $val($name, $default);
    $h  = '<div><label class="' . $label_cls . '">' . $label . '<span class="text-error-500">*</span></label><div class="relative z-20 bg-transparent"><select name="' . $name . '" class="' . $select_cls . '">';
    foreach ($options as $k => $t) {
        $h .= '<option value="' . html_escape($k) . '" class="' . $opt_cls . '"' . ($cur === (string) $k ? ' selected' : '') . '>' . html_escape($t) . '</option>';
    }
    $h .= '</select>' . $chevron . '</div>' . sprintf($err, $name) . '</div>';
    return $h;
};

$text = function ($name, $label, $required, $max, $placeholder = '', $type = 'text', $extra = '') use ($val, $cls, $label_cls, $err) {
    return '<div><label class="' . $label_cls . '">' . $label . ($required ? '<span class="text-error-500">*</span>' : '') . '</label>'
        . '<input type="' . $type . '" name="' . $name . '" ' . ($max ? 'maxlength="' . $max . '"' : '') . ' ' . $extra
        . ' value="' . html_escape($val($name)) . '" placeholder="' . $placeholder . '" class="' . $cls($name) . '" />'
        . sprintf($err, $name) . '</div>';
};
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

        <!-- ============ IDENTITAS ============ -->
        <h4 class="text-sm font-semibold text-gray-800 lg:col-span-2 dark:text-white/90">Identitas Aset</h4>
        <?= $select2('idmaster_product', 'Nomor Barang (Kode Rekening)', $products, TRUE, 'Pilih / cari kode barang...') ?>
        <?= $text('asset_name', 'Deskripsi Aset', TRUE, 255, 'Tanah Gedung Utama RS') ?>
        <?= $enum('asset_source_type', 'Pencatatan SIMAS', $source_types, 'SIMAS') ?>
        <?= $enum('acquisition_condition', 'Kondisi saat Perolehan', $acq_conditions, 'NEW') ?>
        <?= $text('simas_asset_number', 'Nomor Aset SIMAS', FALSE, 100, 'Diisi bila tercatat di SIMAS') ?>
        <?= $text('simas_register_number', 'Nomor Register SIMAS', FALSE, 100) ?>

        <!-- ============ PEROLEHAN ============ -->
        <h4 class="mt-2 text-sm font-semibold text-gray-800 lg:col-span-2 dark:text-white/90">Perolehan</h4>
        <?= $text('acquisition_date', 'Tanggal Pembukuan / Perolehan', TRUE, 0, '', 'date') ?>
        <?= $select2('idmaster_acquisition_source', 'Cara Perolehan', $sources, TRUE, 'Pilih cara perolehan...', FALSE) ?>
        <?= $text('acquisition_value', 'Harga (Rp)', TRUE, 0, '0,00', 'text', 'inputmode="decimal" data-format-number="2"') ?>

        <!-- ============ DATA TANAH ============ -->
        <h4 class="mt-2 text-sm font-semibold text-gray-800 lg:col-span-2 dark:text-white/90">Data Tanah</h4>
        <?= $text('area_m2', 'Luas (m²)', TRUE, 0, '1.250,50', 'text', 'inputmode="decimal" data-format-number="2"') ?>
        <?= $text('address', 'Alamat', TRUE, 255, 'Jl. Mawar No. 1') ?>
        <?= $text('village', 'Desa / Kelurahan', TRUE, 100) ?>
        <?= $text('district', 'Kecamatan', TRUE, 100) ?>
        <?= $text('city', 'Kab / Kota', TRUE, 100) ?>
        <?= $text('land_status', 'Status Hak Tanah', TRUE, 100, 'Contoh: Hak Pakai', 'text') ?>
        <datalist id="land-status-list">
          <option value="Hak Pakai"></option>
          <option value="Hak Milik"></option>
          <option value="Hak Guna Bangunan"></option>
          <option value="Hak Pengelolaan"></option>
          <option value="Belum bersertifikat"></option>
        </datalist>
        <?= $text('certificate_number', 'Nomor Hak (No. Sertifikat)', FALSE, 100) ?>
        <?= $text('certificate_date', 'Tanggal Sertifikat', FALSE, 0, '', 'date') ?>
        <?= $text('land_usage', 'Peruntukan (Penggunaan)', TRUE, 255, 'Diisi manual', 'text', 'required') ?>

        <!-- ============ PENANGGUNG JAWAB & KONDISI ============ -->
        <h4 class="mt-2 text-sm font-semibold text-gray-800 lg:col-span-2 dark:text-white/90">Penanggung Jawab & Kondisi</h4>
        <?= $select2('idmaster_unit', 'Unit Penanggung Jawab', $units, TRUE, 'Pilih / cari unit...') ?>
        <?= $select2('idmaster_condition', 'Kondisi', $conditions, TRUE, 'Pilih kondisi...', FALSE) ?>

        <div class="lg:col-span-2">
          <label class="<?= $label_cls ?>">Keterangan</label>
          <textarea name="description_asset" rows="3" maxlength="2000" placeholder="Keterangan (isi manual)..." class="<?= $area_cls ?><?= $bad('description_asset') ? ' border-error-500 dark:border-error-500' : '' ?>"><?= html_escape($val('description_asset')) ?></textarea>
          <?= sprintf($err, 'description_asset') ?>
        </div>

        <!-- ============ TITIK KOORDINAT (PETA) ============ -->
        <div class="lg:col-span-2" x-data="buildingForm()" data-lat="<?= html_escape($val('latitude')) ?>" data-lng="<?= html_escape($val('longitude')) ?>">
          <div class="mb-3 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
              <h4 class="text-sm font-semibold text-gray-800 dark:text-white/90">Titik Koordinat</h4>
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
              <?= sprintf($err, 'latitude') ?>
            </div>
            <div>
              <label class="<?= $label_cls ?>">Longitude<span class="text-error-500">*</span></label>
              <input type="text" inputmode="decimal" name="longitude" x-ref="lng" @change="syncFromInputs()" value="<?= html_escape($val('longitude')) ?>" placeholder="112.1234567" required class="<?= $cls('longitude') ?>" />
              <?= sprintf($err, 'longitude') ?>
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