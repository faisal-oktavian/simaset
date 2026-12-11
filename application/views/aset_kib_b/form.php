<?php
  $input_cls  = 'dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30';
  $input_err  = 'dark:bg-dark-900 shadow-theme-xs focus:ring-error-500/10 h-11 w-full rounded-lg border border-error-500 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-error-500 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30';
  $select_cls = 'dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4 py-2.5 pr-11 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30';
  $select_err = 'dark:bg-dark-900 shadow-theme-xs focus:ring-error-500/10 h-11 w-full appearance-none rounded-lg border border-error-500 bg-transparent bg-none px-4 py-2.5 pr-11 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-error-500 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30';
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

<div x-data="KibBForm()" class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3">
  <div class="px-5 py-4 sm:px-6 sm:py-5">
    <h3 class="text-base font-medium text-gray-800 dark:text-white/90"><?= $is_edit ? 'Edit Aset KIB B (Peralatan dan Mesin)' : 'Tambah Aset KIB B (Peralatan dan Mesin)' ?></h3>
    <?php if ($is_edit): ?>
      <p class="text-theme-xs mt-1 text-gray-500 dark:text-gray-400">Kode aset: <?= html_escape($row['asset_code']) ?></p>
    <?php else: ?>
      <p class="text-theme-xs mt-1 text-gray-500 dark:text-gray-400">Kode aset dibuat otomatis saat disimpan.</p>
    <?php endif; ?>
  </div>

  <form action="<?= $action ?>" method="post" id="kib-b-form" x-ref="form" class="form" data-confirm-save novalidate>
    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>" />

    <div class="border-t border-gray-100 p-5 sm:p-6 dark:border-gray-800">
      <div class="grid grid-cols-1 gap-x-6 gap-y-5 lg:grid-cols-2">
        <h4 class="text-sm font-semibold text-gray-800 lg:col-span-2 dark:text-white/90">Identitas Aset</h4>

        <div>
          <label class="<?= $label_cls ?>">Nomor Barang (Kode Rekening)<span class="text-error-500">*</span></label>
          <select name="idmaster_product" data-placeholder="Pilih / cari kode barang..." <?= $bad('idmaster_product') ? 'data-invalid="1"' : '' ?> aria-invalid="<?= $bad('idmaster_product') ? 'true' : 'false' ?>" class="<?= $select_cls ?>" required>
            <option value=""></option>
            <?php foreach ($products as $option): ?>
              <?php
                $text = $option['code'] . ' - ' . $option['name'];
                if (isset($option['is_active']) && !(int) $option['is_active']) {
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
          <label class="<?= $label_cls ?>">Nama Barang<span class="text-error-500">*</span></label>
          <input type="text" name="asset_name" maxlength="255" value="<?= html_escape($val('asset_name')) ?>" placeholder="Patient Monitor" class="<?= $cls('asset_name') ?>" aria-invalid="<?= $bad('asset_name') ? 'true' : 'false' ?>" required />
          <?= sprintf($err, 'asset_name', html_escape(strip_tags((string) form_error('asset_name')))) ?>
        </div>

        <div>
          <label class="<?= $label_cls ?>">Merk</label>
          <input type="text" name="brand" maxlength="100" value="<?= html_escape($val('brand')) ?>" placeholder="Mindray" class="<?= $cls('brand') ?>" aria-invalid="<?= $bad('brand') ? 'true' : 'false' ?>" />
          <?= sprintf($err, 'brand', html_escape(strip_tags((string) form_error('brand')))) ?>
        </div>

        <div>
          <label class="<?= $label_cls ?>">Model / Tipe</label>
          <input type="text" name="model" maxlength="150" value="<?= html_escape($val('model')) ?>" placeholder="PM-60" class="<?= $cls('model') ?>" aria-invalid="<?= $bad('model') ? 'true' : 'false' ?>" />
          <?= sprintf($err, 'model', html_escape(strip_tags((string) form_error('model')))) ?>
        </div>

        <div>
          <label class="<?= $label_cls ?>">Serial Number / No. Pabrik</label>
          <input type="text" name="serial_number" maxlength="150" value="<?= html_escape($val('serial_number')) ?>" class="<?= $cls('serial_number') ?>" aria-invalid="<?= $bad('serial_number') ? 'true' : 'false' ?>" />
          <?= sprintf($err, 'serial_number', html_escape(strip_tags((string) form_error('serial_number')))) ?>
        </div>

        <div>
          <label class="<?= $label_cls ?>">Nomor Inventaris Fisik (label)</label>
          <input type="text" name="asset_number" maxlength="100" value="<?= html_escape($val('asset_number')) ?>" placeholder="INV-B-000125" class="<?= $cls('asset_number') ?>" aria-invalid="<?= $bad('asset_number') ? 'true' : 'false' ?>" />
          <?= sprintf($err, 'asset_number', html_escape(strip_tags((string) form_error('asset_number')))) ?>
        </div>

        <div>
          <label class="<?= $label_cls ?>">Ukuran (tidak wajib)</label>
          <input type="text" name="size_asset" maxlength="100" value="<?= html_escape($val('size_asset')) ?>" placeholder="120 x 60 cm" class="<?= $cls('size_asset') ?>" aria-invalid="<?= $bad('size_asset') ? 'true' : 'false' ?>" />
          <?= sprintf($err, 'size_asset', html_escape(strip_tags((string) form_error('size_asset')))) ?>
        </div>

        <div>
          <label class="<?= $label_cls ?>">Bahan</label>
          <input type="text" name="material" maxlength="100" value="<?= html_escape($val('material')) ?>" placeholder="Besi" class="<?= $cls('material') ?>" aria-invalid="<?= $bad('material') ? 'true' : 'false' ?>" />
          <?= sprintf($err, 'material', html_escape(strip_tags((string) form_error('material')))) ?>
        </div>

        <div>
          <label class="<?= $label_cls ?>">Warna</label>
          <input type="text" name="color" maxlength="50" value="<?= html_escape($val('color')) ?>" placeholder="Putih" class="<?= $cls('color') ?>" aria-invalid="<?= $bad('color') ? 'true' : 'false' ?>" />
          <?= sprintf($err, 'color', html_escape(strip_tags((string) form_error('color')))) ?>
        </div>

        <div>
          <label class="<?= $label_cls ?>">Pencatatan SIMAS<span class="text-error-500">*</span></label>
          <div class="relative z-20 bg-transparent">
            <select name="asset_source_type" class="<?= $bad('asset_source_type') ? $select_err : $select_cls ?>" aria-invalid="<?= $bad('asset_source_type') ? 'true' : 'false' ?>" required>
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
          <label class="<?= $label_cls ?>">Nomor Aset SIMAS</label>
          <input type="text" name="simas_asset_number" maxlength="100" value="<?= html_escape($val('simas_asset_number')) ?>" placeholder="Diisi bila tercatat di SIMAS" class="<?= $cls('simas_asset_number') ?>" aria-invalid="<?= $bad('simas_asset_number') ? 'true' : 'false' ?>" />
          <?= sprintf($err, 'simas_asset_number', html_escape(strip_tags((string) form_error('simas_asset_number')))) ?>
        </div>

        <div>
          <label class="<?= $label_cls ?>">Nomor Register SIMAS</label>
          <input type="text" name="simas_register_number" maxlength="100" value="<?= html_escape($val('simas_register_number')) ?>" class="<?= $cls('simas_register_number') ?>" aria-invalid="<?= $bad('simas_register_number') ? 'true' : 'false' ?>" />
          <?= sprintf($err, 'simas_register_number', html_escape(strip_tags((string) form_error('simas_register_number')))) ?>
        </div>

        <h4 class="mt-2 text-sm font-semibold text-gray-800 lg:col-span-2 dark:text-white/90">Perolehan</h4>

        <div>
          <label class="<?= $label_cls ?>">Tanggal Pembukuan / Perolehan<span class="text-error-500">*</span></label>
          <input type="date" name="acquisition_date" value="<?= html_escape($val('acquisition_date')) ?>" class="<?= $cls('acquisition_date') ?>" aria-invalid="<?= $bad('acquisition_date') ? 'true' : 'false' ?>" required />
          <?= sprintf($err, 'acquisition_date', html_escape(strip_tags((string) form_error('acquisition_date')))) ?>
        </div>

        <div>
          <label class="<?= $label_cls ?>">Harga Perolehan per Item (Rp)<span class="text-error-500">*</span></label>
          <input type="number" name="acquisition_value" value="<?= html_escape($val('acquisition_value')) ?>" placeholder="0" step="0.01" min="0" class="<?= $cls('acquisition_value') ?>" aria-invalid="<?= $bad('acquisition_value') ? 'true' : 'false' ?>" required />
          <?= sprintf($err, 'acquisition_value', html_escape(strip_tags((string) form_error('acquisition_value')))) ?>
        </div>

        <div>
          <label class="<?= $label_cls ?>">Cara Perolehan<span class="text-error-500">*</span></label>
          <select name="idmaster_acquisition_source" data-placeholder="Pilih cara perolehan..." <?= $bad('idmaster_acquisition_source') ? 'data-invalid="1"' : '' ?> aria-invalid="<?= $bad('idmaster_acquisition_source') ? 'true' : 'false' ?>" class="<?= $select_cls ?>" required>
            <option value=""></option>
            <?php foreach ($sources as $option): ?>
              <?php $text = $option['name'] . (isset($option['is_active']) && !(int) $option['is_active'] ? ' (nonaktif)' : ''); ?>
              <option value="<?= (int) $option['id'] ?>" <?= (string) $val('idmaster_acquisition_source') === (string) $option['id'] ? 'selected' : '' ?>>
                <?= html_escape($text) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <?= sprintf($err, 'idmaster_acquisition_source', html_escape(strip_tags((string) form_error('idmaster_acquisition_source')))) ?>
        </div>

        <div>
          <label class="<?= $label_cls ?>">Sumber Dana</label>
          <select name="idmaster_funding_source" data-placeholder="Pilih sumber dana..." <?= $bad('idmaster_funding_source') ? 'data-invalid="1"' : '' ?> aria-invalid="<?= $bad('idmaster_funding_source') ? 'true' : 'false' ?>" class="<?= $select_cls ?>">
            <option value=""></option>
            <?php foreach ($fundings as $option): ?>
              <?php $text = $option['name'] . (isset($option['is_active']) && !(int) $option['is_active'] ? ' (nonaktif)' : ''); ?>
              <option value="<?= (int) $option['id'] ?>" <?= (string) $val('idmaster_funding_source') === (string) $option['id'] ? 'selected' : '' ?>>
                <?= html_escape($text) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <?= sprintf($err, 'idmaster_funding_source', html_escape(strip_tags((string) form_error('idmaster_funding_source')))) ?>
        </div>

        <div>
          <label class="<?= $label_cls ?>">Vendor</label>
          <select name="idmaster_vendor" data-placeholder="Pilih / cari vendor..." <?= $bad('idmaster_vendor') ? 'data-invalid="1"' : '' ?> aria-invalid="<?= $bad('idmaster_vendor') ? 'true' : 'false' ?>" class="<?= $select_cls ?>">
            <option value=""></option>
            <?php foreach ($vendors as $option): ?>
              <?php
                $text = (!empty($option['code']) ? $option['code'] . ' - ' : '') . $option['name'];
                if (isset($option['is_active']) && !(int) $option['is_active']) {
                    $text .= ' (nonaktif)';
                }
              ?>
              <option value="<?= (int) $option['id'] ?>" <?= (string) $val('idmaster_vendor') === (string) $option['id'] ? 'selected' : '' ?>>
                <?= html_escape($text) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <?= sprintf($err, 'idmaster_vendor', html_escape(strip_tags((string) form_error('idmaster_vendor')))) ?>
        </div>

        <div>
          <label class="<?= $label_cls ?>">No. Dokumen (PO / BAST)</label>
          <input type="text" name="purchase_document_number" maxlength="100" value="<?= html_escape($val('purchase_document_number')) ?>" placeholder="BAST/RS/001/2026" class="<?= $cls('purchase_document_number') ?>" aria-invalid="<?= $bad('purchase_document_number') ? 'true' : 'false' ?>" />
          <?= sprintf($err, 'purchase_document_number', html_escape(strip_tags((string) form_error('purchase_document_number')))) ?>
        </div>

        <div>
          <label class="<?= $label_cls ?>">Keterangan Barang<span class="text-error-500">*</span></label>
          <div class="relative z-20 bg-transparent">
            <select name="acquisition_condition" class="<?= $bad('acquisition_condition') ? $select_err : $select_cls ?>" aria-invalid="<?= $bad('acquisition_condition') ? 'true' : 'false' ?>" required>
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

        <h4 class="mt-2 text-sm font-semibold text-gray-800 lg:col-span-2 dark:text-white/90">Khusus Kendaraan <span class="text-theme-xs font-normal text-gray-500 dark:text-gray-400">(kosongkan bila bukan kendaraan)</span></h4>

        <div>
          <label class="<?= $label_cls ?>">No. Rangka</label>
          <input type="text" name="chassis_number" maxlength="100" value="<?= html_escape($val('chassis_number')) ?>" class="<?= $cls('chassis_number') ?>" aria-invalid="<?= $bad('chassis_number') ? 'true' : 'false' ?>" />
          <?= sprintf($err, 'chassis_number', html_escape(strip_tags((string) form_error('chassis_number')))) ?>
        </div>

        <div>
          <label class="<?= $label_cls ?>">No. Mesin</label>
          <input type="text" name="engine_number" maxlength="100" value="<?= html_escape($val('engine_number')) ?>" class="<?= $cls('engine_number') ?>" aria-invalid="<?= $bad('engine_number') ? 'true' : 'false' ?>" />
          <?= sprintf($err, 'engine_number', html_escape(strip_tags((string) form_error('engine_number')))) ?>
        </div>

        <div>
          <label class="<?= $label_cls ?>">Nopol</label>
          <input type="text" name="plate_number" maxlength="20" value="<?= html_escape($val('plate_number')) ?>" placeholder="L 1234 AB" style="text-transform:uppercase" class="<?= $cls('plate_number') ?>" aria-invalid="<?= $bad('plate_number') ? 'true' : 'false' ?>" />
          <?= sprintf($err, 'plate_number', html_escape(strip_tags((string) form_error('plate_number')))) ?>
        </div>

        <div>
          <label class="<?= $label_cls ?>">No. BPKB</label>
          <input type="text" name="bpkb_number" maxlength="100" value="<?= html_escape($val('bpkb_number')) ?>" class="<?= $cls('bpkb_number') ?>" aria-invalid="<?= $bad('bpkb_number') ? 'true' : 'false' ?>" />
          <?= sprintf($err, 'bpkb_number', html_escape(strip_tags((string) form_error('bpkb_number')))) ?>
        </div>

        <h4 class="mt-2 text-sm font-semibold text-gray-800 lg:col-span-2 dark:text-white/90">Penanggung Jawab, Lokasi & Kondisi</h4>

        <div>
          <label class="<?= $label_cls ?>">Unit Penanggung Jawab<span class="text-error-500">*</span></label>
          <select name="idmaster_unit" data-placeholder="Pilih / cari unit..." <?= $bad('idmaster_unit') ? 'data-invalid="1"' : '' ?> aria-invalid="<?= $bad('idmaster_unit') ? 'true' : 'false' ?>" class="<?= $select_cls ?>" required>
            <option value=""></option>
            <?php foreach ($units as $option): ?>
              <?php
                $text = $option['code'] . ' - ' . $option['name'];
                if (isset($option['is_active']) && !(int) $option['is_active']) {
                    $text .= ' (nonaktif)';
                }
              ?>
              <option value="<?= (int) $option['id'] ?>" <?= (string) $val('idmaster_unit') === (string) $option['id'] ? 'selected' : '' ?>>
                <?= html_escape($text) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <?= sprintf($err, 'idmaster_unit', html_escape(strip_tags((string) form_error('idmaster_unit')))) ?>
        </div>

        <div>
          <label class="<?= $label_cls ?>">Kondisi<span class="text-error-500">*</span></label>
          <select name="idmaster_condition" data-placeholder="Pilih kondisi..." <?= $bad('idmaster_condition') ? 'data-invalid="1"' : '' ?> aria-invalid="<?= $bad('idmaster_condition') ? 'true' : 'false' ?>" class="<?= $select_cls ?>" required>
            <option value=""></option>
            <?php foreach ($conditions as $option): ?>
              <?php $text = $option['name'] . (isset($option['is_active']) && !(int) $option['is_active'] ? ' (nonaktif)' : ''); ?>
              <option value="<?= (int) $option['id'] ?>" <?= (string) $val('idmaster_condition') === (string) $option['id'] ? 'selected' : '' ?>>
                <?= html_escape($text) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <?= sprintf($err, 'idmaster_condition', html_escape(strip_tags((string) form_error('idmaster_condition')))) ?>
        </div>

        <div>
          <label class="<?= $label_cls ?>">Gedung (bila ada)</label>
          <select name="idmaster_building" data-placeholder="Pilih / cari gedung..." <?= $bad('idmaster_building') ? 'data-invalid="1"' : '' ?> aria-invalid="<?= $bad('idmaster_building') ? 'true' : 'false' ?>" class="<?= $select_cls ?>">
            <option value=""></option>
            <?php foreach ($buildings as $option): ?>
              <?php
                $text = (!empty($option['code']) ? $option['code'] . ' - ' : '') . $option['name'];
                if (isset($option['is_active']) && !(int) $option['is_active']) {
                    $text .= ' (nonaktif)';
                }
              ?>
              <option value="<?= (int) $option['id'] ?>" <?= (string) $val('idmaster_building') === (string) $option['id'] ? 'selected' : '' ?>>
                <?= html_escape($text) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <?= sprintf($err, 'idmaster_building', html_escape(strip_tags((string) form_error('idmaster_building')))) ?>
        </div>

        <div>
          <label class="<?= $label_cls ?>">Ruangan</label>
          <select name="idmaster_room" data-placeholder="Pilih / cari ruangan..." <?= $bad('idmaster_room') ? 'data-invalid="1"' : '' ?> aria-invalid="<?= $bad('idmaster_room') ? 'true' : 'false' ?>" class="<?= $select_cls ?>">
            <option value=""></option>
            <?php foreach ($rooms as $option): ?>
              <?php
                $text = (!empty($option['code']) ? $option['code'] . ' - ' : '') . $option['name'];
                if (isset($option['is_active']) && !(int) $option['is_active']) {
                    $text .= ' (nonaktif)';
                }
              ?>
              <option value="<?= (int) $option['id'] ?>" <?= (string) $val('idmaster_room') === (string) $option['id'] ? 'selected' : '' ?>>
                <?= html_escape($text) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <?= sprintf($err, 'idmaster_room', html_escape(strip_tags((string) form_error('idmaster_room')))) ?>
        </div>

        <div class="lg:col-span-2">
          <label class="<?= $label_cls ?>">Keterangan</label>
          <textarea name="description_asset" rows="3" maxlength="2000" placeholder="Keterangan..." class="<?= $area_cls ?><?= $bad('description_asset') ? ' border-error-500 dark:border-error-500' : '' ?>"><?= html_escape($val('description_asset')) ?></textarea>
          <?= sprintf($err, 'description_asset', html_escape(strip_tags((string) form_error('description_asset')))) ?>
        </div>
      </div>

      <div class="mt-6 flex items-center gap-3 lg:justify-end">
        <a href="<?= site_url('aset_kib_b') ?>" data-menu-nav class="<?= $btn_cls ?> w-full sm:w-auto">Batal</a>
        <button type="submit" class="bg-brand-500 shadow-theme-xs hover:bg-brand-600 flex w-full justify-center rounded-lg px-4 py-3 text-sm font-medium text-white transition sm:w-auto">Simpan</button>
      </div>
    </div>
  </form>
</div>
