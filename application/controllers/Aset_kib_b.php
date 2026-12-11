<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Aset KIB B (Peralatan dan Mesin) - halaman terpisah (list, tambah, edit), pola sama dengan KIB A.
 * Data umum disimpan di tabel asset, data khusus KIB B (ukuran, bahan, warna, data kendaraan) di asset_kib_b.
 */
class Aset_kib_b extends Admin_Controller
{
    private $source_types = array(
        'SIMAS'     => 'Tercatat di SIMAS',
        'NON_SIMAS' => 'Tidak tercatat di SIMAS',
    );

    private $acq_conditions = array(
        'NEW' => 'Baru',
        'OLD' => 'Lama (termasuk hibah)',
    );

    /** Data aset yang sedang diedit (dipakai callback validasi relasi & keunikan). */
    private $current = null;

    public function __construct()
    {
        parent::__construct();
        $this->require_access('aset_kib_b');
        $this->load->model('Aset_kib_b_model');
    }

    public function index()
    {
        $data = array('rows' => $this->Aset_kib_b_model->all());

        $page_config = array(
            'title'            => 'Aset KIB B (Peralatan dan Mesin)',
            'page'             => 'aset_kib_b',
            'breadcrumb'       => array('Aset', 'KIB B'),
            'breadcrumb_links' => array('aset_kib_b'),
            'page_data'        => array(
                'success' => $this->session->flashdata('success'),
                'error'   => $this->session->flashdata('error'),
            ),
        );

        $this->render('aset_kib_b/index', $data, $page_config);
    }

    public function create()
    {
        $this->form_page(null);
    }

    public function store()
    {
        if ($this->input->method() !== 'post') {
            redirect('aset_kib_b');
        }

        $this->apply_rules(0);
        if (!$this->form_validation->run()) {
            return $this->form_page(null, TRUE);
        }

        if (!$this->Aset_kib_b_model->insert($this->collect_asset(), $this->collect_kib())) {
            $this->session->set_flashdata('error', 'Data aset gagal disimpan.');
            redirect('aset_kib_b');
        }

        $this->session->set_flashdata('success', 'Data aset berhasil ditambahkan.');
        redirect('aset_kib_b');
    }

    public function edit($id = 0)
    {
        $row = $this->Aset_kib_b_model->find($id);
        if (!$row) {
            $this->session->set_flashdata('error', 'Data aset tidak ditemukan.');
            redirect('aset_kib_b');
        }
        $this->form_page($row);
    }

    public function update($id = 0)
    {
        if ($this->input->method() !== 'post') {
            redirect('aset_kib_b');
        }

        $row = $this->Aset_kib_b_model->find($id);
        if (!$row) {
            $this->session->set_flashdata('error', 'Data aset tidak ditemukan.');
            redirect('aset_kib_b');
        }

        $this->current = $row;
        $this->apply_rules((int) $id);
        if (!$this->form_validation->run()) {
            return $this->form_page($row, TRUE);
        }

        if (!$this->Aset_kib_b_model->update($id, $this->collect_asset(), $this->collect_kib())) {
            $this->session->set_flashdata('error', 'Data aset gagal diperbarui.');
            redirect('aset_kib_b');
        }

        $this->session->set_flashdata('success', 'Data aset berhasil diperbarui.');
        redirect('aset_kib_b');
    }

    public function delete($id = 0)
    {
        if ($this->input->method() !== 'post') {
            return $this->json(array('status' => false, 'message' => 'Metode tidak diizinkan.'), 405);
        }

        if (!$this->Aset_kib_b_model->find($id)) {
            return $this->json(array('status' => false, 'message' => 'Data tidak ditemukan.'), 404);
        }

        if (!$this->Aset_kib_b_model->delete($id)) {   // soft delete (status = 0)
            return $this->json(array('status' => false, 'message' => 'Data aset gagal dihapus.'), 500);
        }

        $this->session->set_flashdata('success', 'Data aset berhasil dihapus.');
        return $this->json(array('status' => true, 'message' => 'Data aset berhasil dihapus.'));
    }

    // ------------------------------------------------------------ helpers
    private function form_page($row, $has_error = FALSE)
    {
        $is_edit = $row !== null;
        $errors  = $has_error ? $this->form_validation->error_array() : array();
        $m       = $this->Aset_kib_b_model;
        $keep    = function ($f) use ($row) { return $row ? $row[$f] : null; };

        // Pilihan dropdown = data aktif; pilihan lama yang sudah nonaktif tetap muncul saat edit.
        $data = array(
            'row'            => $row,
            'is_edit'        => $is_edit,
            'errors'         => $errors,
            'products'       => $m->options('master_product', 'idmaster_product', 'product_code', 'product_name', $keep('idmaster_product'), TRUE),
            'units'          => $m->options('master_unit', 'idmaster_unit', 'unit_code', 'unit_name', $keep('idmaster_unit')),
            'buildings'      => $m->options('master_building', 'idmaster_building', 'building_code', 'building_name', $keep('idmaster_building')),
            'rooms'          => $m->rooms($keep('idmaster_room')),
            'conditions'     => $m->options('master_condition', 'idmaster_condition', 'condition_code', 'condition_name', $keep('idmaster_condition')),
            'sources'        => $m->options('master_acquisition_source', 'idmaster_acquisition_source', 'source_code', 'source_name', $keep('idmaster_acquisition_source')),
            'fundings'       => $m->options('master_funding_source', 'idmaster_funding_source', 'funding_code', 'funding_name', $keep('idmaster_funding_source')),
            'vendors'        => $m->options('master_vendor', 'idmaster_vendor', 'vendor_code', 'vendor_name', $keep('idmaster_vendor')),
            'source_types'   => $this->source_types,
            'acq_conditions' => $this->acq_conditions,
            'action'         => $is_edit
                ? site_url('aset_kib_b/update/' . $row['idasset'])
                : site_url('aset_kib_b/store'),
        );

        $page_config = array(
            'title'            => $is_edit ? 'Edit Aset KIB B' : 'Tambah Aset KIB B',
            'page'             => 'aset_kib_b',
            'breadcrumb'       => array('Aset', 'KIB B', $is_edit ? 'Edit' : 'Tambah'),
            'breadcrumb_links' => array('aset_kib_b', 'aset_kib_b'),
            'page_data'        => $has_error ? array(
                'swalError'  => 'Periksa kembali isian Anda.',
                'formErrors' => $errors,
            ) : array(),
        );

        $this->render('aset_kib_b/form', $data, $page_config);
    }

    private function apply_rules($id)
    {
        $req = array('required' => '%s wajib diisi.');
        $sel = array('required' => '%s wajib dipilih.');
        $fv  = $this->form_validation;

        // serial_number di DB UNIQUE untuk SEMUA baris (termasuk status=0), jadi cek unik tanpa filter status
        $unique_serial = $id
            ? 'edit_unique[asset.serial_number.' . $id . '.idasset]'
            : 'is_unique[asset.serial_number]';

        $fv->set_rules('idmaster_product', 'Nomor barang (kode rekening)', 'trim|required|callback_ref_valid[master_product.idmaster_product]', $sel);
        $fv->set_rules('asset_name', 'Nama barang', 'trim|required|max_length[255]', $req);
        $fv->set_rules('acquisition_date', 'Tanggal pembukuan', 'trim|required|callback_date_valid', $req);
        $fv->set_rules('idmaster_acquisition_source', 'Cara perolehan', 'trim|required|callback_ref_valid[master_acquisition_source.idmaster_acquisition_source]', $sel);
        $fv->set_rules('idmaster_funding_source', 'Sumber dana', 'trim|callback_ref_valid[master_funding_source.idmaster_funding_source]');
        $fv->set_rules('idmaster_vendor', 'Vendor', 'trim|callback_ref_valid[master_vendor.idmaster_vendor]');
        $fv->set_rules('purchase_document_number', 'Nomor dokumen perolehan', 'trim|max_length[100]');
        $fv->set_rules(
            'acquisition_value', 'Harga perolehan', 'trim|required|numeric|greater_than_equal_to[0]|less_than[10000000000000000]',
            array('required' => '%s wajib diisi.', 'numeric' => '%s harus berupa angka.')
        );
        $fv->set_rules('acquisition_condition', 'Keterangan barang', 'trim|required|in_list[' . implode(',', array_keys($this->acq_conditions)) . ']', $sel);
        $fv->set_rules('asset_source_type', 'Pencatatan SIMAS', 'trim|required|in_list[' . implode(',', array_keys($this->source_types)) . ']', $sel);
        $fv->set_rules('simas_asset_number', 'Nomor aset SIMAS', 'trim|max_length[100]');
        $fv->set_rules('simas_register_number', 'Nomor register SIMAS', 'trim|max_length[100]');

        $fv->set_rules('brand', 'Merk', 'trim|max_length[100]');
        $fv->set_rules('model', 'Model / tipe', 'trim|max_length[150]');
        $fv->set_rules(
            'serial_number', 'Serial number / No. pabrik', 'trim|max_length[150]|' . $unique_serial,
            array('is_unique' => '%s sudah dipakai.', 'edit_unique' => '%s sudah dipakai.')
        );
        $fv->set_rules('asset_number', 'Nomor inventaris fisik', 'trim|max_length[100]');
        $fv->set_rules('size_asset', 'Ukuran', 'trim|max_length[100]');
        $fv->set_rules('material', 'Bahan', 'trim|max_length[100]');
        $fv->set_rules('color', 'Warna', 'trim|max_length[50]');

        $fv->set_rules('chassis_number', 'No. rangka', 'trim|max_length[100]');
        $fv->set_rules('engine_number', 'No. mesin', 'trim|max_length[100]');
        $fv->set_rules('plate_number', 'Nopol', 'trim|max_length[20]');
        $fv->set_rules('bpkb_number', 'No. BPKB', 'trim|max_length[100]');

        $fv->set_rules('idmaster_unit', 'Unit penanggung jawab', 'trim|required|callback_ref_valid[master_unit.idmaster_unit]', $sel);
        $fv->set_rules('idmaster_building', 'Gedung', 'trim|callback_ref_valid[master_building.idmaster_building]');
        $fv->set_rules('idmaster_room', 'Ruangan', 'trim|callback_ref_valid[master_room.idmaster_room]|callback_room_match');
        $fv->set_rules('idmaster_condition', 'Kondisi', 'trim|required|callback_ref_valid[master_condition.idmaster_condition]', $sel);
        $fv->set_rules('description_asset', 'Keterangan', 'trim|max_length[2000]');
    }

    /** Relasi harus ada & aktif (kecuali itu nilai lama aset ini sendiri). Param: "tabel.kolom_pk". */
    public function ref_valid($value, $param)
    {
        if ($value === '' || $value === null) {
            return TRUE; // kosong ditangani aturan 'required'
        }
        list($table, $pk) = explode('.', $param);
        $keep = ($this->current && isset($this->current[$pk])) ? $this->current[$pk] : null;
        if ($this->Aset_kib_b_model->usable($table, $pk, $value, $keep, $table === 'master_product')) {
            return TRUE;
        }
        $this->form_validation->set_message('ref_valid', '%s tidak valid.');
        return FALSE;
    }

    /** Bila gedung dan ruangan sama-sama dipilih, ruangan harus berada di gedung itu. */
    public function room_match($room)
    {
        $building = trim((string) $this->input->post('idmaster_building'));
        if ($room === '' || $room === null || $building === '') {
            return TRUE;
        }
        if ((int) $this->Aset_kib_b_model->room_building($room) === (int) $building) {
            return TRUE;
        }
        $this->form_validation->set_message('room_match', '%s tidak berada di gedung yang dipilih.');
        return FALSE;
    }

    public function date_valid($value)
    {
        if ($value === '' || $value === null) {
            return TRUE;
        }
        $d = DateTime::createFromFormat('Y-m-d', $value);
        if ($d && $d->format('Y-m-d') === $value) {
            return TRUE;
        }
        $this->form_validation->set_message('date_valid', '%s tidak valid.');
        return FALSE;
    }

    private function nullable($v)
    {
        $v = trim((string) $v);
        return $v === '' ? NULL : $v;
    }

    private function nullable_id($v)
    {
        $v = $this->nullable($v);
        return $v === NULL ? NULL : (int) $v;
    }

    /** Kolom tabel asset. */
    private function collect_asset()
    {
        $in   = function ($k) { return $this->input->post($k, TRUE); };
        $date = $in('acquisition_date');
        $is_simas = $in('asset_source_type') === 'SIMAS';
        $product  = (int) $in('idmaster_product');

        $room     = $this->nullable_id($in('idmaster_room'));
        $building = $this->nullable_id($in('idmaster_building'));
        if ($room !== NULL && $building === NULL) {
            $building = $this->Aset_kib_b_model->room_building($room);   // gedung ikut ruangan
        }

        return array(
            'asset_name'                  => $in('asset_name'),
            'idmaster_product'            => $product,
            'asset_source_type'           => $in('asset_source_type'),
            'simas_asset_number'          => $is_simas ? $this->nullable($in('simas_asset_number')) : NULL,
            'simas_register_number'       => $is_simas ? $this->nullable($in('simas_register_number')) : NULL,
            'acquisition_condition'       => $in('acquisition_condition'),
            'idmaster_acquisition_source' => (int) $in('idmaster_acquisition_source'),
            'idmaster_funding_source'     => $this->nullable_id($in('idmaster_funding_source')),
            'acquisition_date'            => $date,
            'acquisition_year'            => (int) substr($date, 0, 4),   // tgl perolehan = tgl pembukuan
            'acquisition_value'           => (float) $in('acquisition_value'),
            'idmaster_vendor'             => $this->nullable_id($in('idmaster_vendor')),
            'purchase_document_number'    => $this->nullable($in('purchase_document_number')),
            'brand'                       => $this->nullable($in('brand')),
            'model'                       => $this->nullable($in('model')),
            'serial_number'               => $this->nullable($in('serial_number')),   // kosong = NULL (kolom UNIQUE)
            'asset_number'                => $this->nullable($in('asset_number')),
            'idmaster_condition'          => (int) $in('idmaster_condition'),
            'idmaster_unit'               => (int) $in('idmaster_unit'),
            'idmaster_building'           => $building,
            'idmaster_room'               => $room,
            'asset_usage_type'            => $this->Aset_kib_b_model->product_usage($product),
            'description_asset'           => $this->nullable($in('description_asset')),
        );
    }

    /** Kolom tabel asset_kib_b. */
    private function collect_kib()
    {
        $in    = function ($k) { return $this->input->post($k, TRUE); };
        $plate = $this->nullable($in('plate_number'));

        return array(
            'size_asset'     => $this->nullable($in('size_asset')),
            'material'       => $this->nullable($in('material')),
            'color'          => $this->nullable($in('color')),
            'chassis_number' => $this->nullable($in('chassis_number')),
            'engine_number'  => $this->nullable($in('engine_number')),
            'plate_number'   => $plate === NULL ? NULL : strtoupper($plate),
            'bpkb_number'    => $this->nullable($in('bpkb_number')),
        );
    }
}