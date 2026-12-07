<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Aset KIB A (Tanah) - halaman terpisah (list, tambah, edit), pola sama dengan Master Barang.
 * Data umum disimpan di tabel asset, data khusus tanah di asset_kib_a.
 */
class Aset_kib_a extends Admin_Controller
{
    private $source_types = array(
        'SIMAS'     => 'Tercatat di SIMAS',
        'NON_SIMAS' => 'Tidak tercatat di SIMAS',
    );

    private $acq_conditions = array(
        'NEW' => 'Baru',
        'OLD' => 'Lama (termasuk hibah)',
    );

    /** Data aset yang sedang diedit (dipakai callback validasi relasi). */
    private $current = null;

    public function __construct()
    {
        parent::__construct();
        $this->require_access('aset_kib_a');
        $this->load->model('Aset_kib_a_model');
    }

    public function index()
    {
        $data = array('rows' => $this->Aset_kib_a_model->all());

        $page_config = array(
            'title'            => 'Aset KIB A (Tanah)',
            'page'             => 'aset_kib_a',
            'breadcrumb'       => array('Aset', 'KIB A'),
            'breadcrumb_links' => array('aset_kib_a'),
            'page_data'        => array(
                'success' => $this->session->flashdata('success'),
                'error'   => $this->session->flashdata('error'),
            ),
        );

        $this->render('aset_kib_a/index', $data, $page_config);
    }

    public function create()
    {
        $this->form_page(null);
    }

    public function store()
    {
        if ($this->input->method() !== 'post') {
            redirect('aset_kib_a');
        }

        $this->apply_rules();
        $valid = $this->form_validation->run();
        if (!$valid) {
            return $this->form_page(null, TRUE);
        }

        if (!$this->Aset_kib_a_model->insert($this->collect_asset(), $this->collect_kib())) {
            $this->session->set_flashdata('error', 'Data aset tanah gagal disimpan.');
            redirect('aset_kib_a');
        }

        $this->session->set_flashdata('success', 'Data aset tanah berhasil ditambahkan.');
        redirect('aset_kib_a');
    }

    public function edit($id = 0)
    {
        $row = $this->Aset_kib_a_model->find($id);
        if (!$row) {
            $this->session->set_flashdata('error', 'Data aset tanah tidak ditemukan.');
            redirect('aset_kib_a');
        }
        $this->form_page($row);
    }

    public function update($id = 0)
    {
        if ($this->input->method() !== 'post') {
            redirect('aset_kib_a');
        }

        $row = $this->Aset_kib_a_model->find($id);
        if (!$row) {
            $this->session->set_flashdata('error', 'Data aset tanah tidak ditemukan.');
            redirect('aset_kib_a');
        }

        $this->current = $row;
        $this->apply_rules();
        $valid = $this->form_validation->run();
        if (!$valid) {
            return $this->form_page($row, TRUE);
        }

        if (!$this->Aset_kib_a_model->update($id, $this->collect_asset(), $this->collect_kib())) {
            $this->session->set_flashdata('error', 'Data aset tanah gagal diperbarui.');
            redirect('aset_kib_a');
        }

        $this->session->set_flashdata('success', 'Data aset tanah berhasil diperbarui.');
        redirect('aset_kib_a');
    }

    public function delete($id = 0)
    {
        if ($this->input->method() !== 'post') {
            return $this->json(array('status' => false, 'message' => 'Metode tidak diizinkan.'), 405);
        }

        if (!$this->Aset_kib_a_model->find($id)) {
            return $this->json(array('status' => false, 'message' => 'Data tidak ditemukan.'), 404);
        }

        if (!$this->Aset_kib_a_model->delete($id)) {   // soft delete (status = 0)
            return $this->json(array('status' => false, 'message' => 'Data aset tanah gagal dihapus.'), 500);
        }

        $this->session->set_flashdata('success', 'Data aset tanah berhasil dihapus.');
        return $this->json(array('status' => true, 'message' => 'Data aset tanah berhasil dihapus.'));
    }

    // ------------------------------------------------------------ helpers
    private function form_page($row, $has_error = FALSE)
    {
        $is_edit = $row !== null;
        $errors  = $has_error ? $this->form_validation->error_array() : array();
        $m       = $this->Aset_kib_a_model;
        $keep    = function ($f) use ($row) { return $row ? $row[$f] : null; };

        // Pilihan dropdown = data aktif; pilihan lama yang sudah nonaktif tetap muncul saat edit.
        $data = array(
            'row'            => $row,
            'is_edit'        => $is_edit,
            'errors'         => $errors,
            'products'       => $m->options('master_product', 'idmaster_product', 'product_code', 'product_name', $keep('idmaster_product'), TRUE),
            'units'          => $m->options('master_unit', 'idmaster_unit', 'unit_code', 'unit_name', $keep('idmaster_unit')),
            'conditions'     => $m->options('master_condition', 'idmaster_condition', 'condition_code', 'condition_name', $keep('idmaster_condition')),
            'sources'        => $m->options('master_acquisition_source', 'idmaster_acquisition_source', 'source_code', 'source_name', $keep('idmaster_acquisition_source')),
            'source_types'   => $this->source_types,
            'acq_conditions' => $this->acq_conditions,
            'action'         => $is_edit
                ? site_url('aset_kib_a/update/' . $row['idasset'])
                : site_url('aset_kib_a/store'),
        );

        $page_config = array(
            'title'            => $is_edit ? 'Edit Aset Tanah' : 'Tambah Aset Tanah',
            'page'             => 'aset_kib_a',
            'breadcrumb'       => array('Aset', 'KIB A', $is_edit ? 'Edit' : 'Tambah'),
            'breadcrumb_links' => array('aset_kib_a', 'aset_kib_a'),
            'page_data'        => $has_error ? array(
                'swalError'  => 'Periksa kembali isian Anda.',
                'formErrors' => $errors,
            ) : array(),
        );

        $this->render('aset_kib_a/form', $data, $page_config);
    }

    private function apply_rules()
    {
        $req = array('required' => '%s wajib diisi.');
        $sel = array('required' => '%s wajib dipilih.');
        $fv  = $this->form_validation;

        $fv->set_rules('idmaster_product', 'Kode barang (rekening)', 'trim|required|callback_ref_valid[master_product.idmaster_product]', $sel);
        $fv->set_rules('asset_name', 'Deskripsi aset', 'trim|required|max_length[255]', $req);
        $fv->set_rules('acquisition_date', 'Tanggal pembukuan', 'trim|required|callback_date_valid', $req);
        $fv->set_rules('idmaster_acquisition_source', 'Cara perolehan', 'trim|required|callback_ref_valid[master_acquisition_source.idmaster_acquisition_source]', $sel);
        $fv->set_rules(
            'acquisition_value', 'Harga', 'trim|required|numeric|greater_than_equal_to[0]|less_than[10000000000000000]',
            array('required' => '%s wajib diisi.', 'numeric' => '%s harus berupa angka.')
        );
        $fv->set_rules('acquisition_condition', 'Keterangan barang', 'trim|required|in_list[' . implode(',', array_keys($this->acq_conditions)) . ']', $sel);
        $fv->set_rules('asset_source_type', 'Pencatatan SIMAS', 'trim|required|in_list[' . implode(',', array_keys($this->source_types)) . ']', $sel);
        $fv->set_rules('simas_asset_number', 'Nomor aset SIMAS', 'trim|max_length[100]');
        $fv->set_rules('simas_register_number', 'Nomor register SIMAS', 'trim|max_length[100]');

        $fv->set_rules(
            'area_m2', 'Luas', 'trim|required|numeric|greater_than[0]|less_than[1000000000000]',
            array('required' => '%s wajib diisi.', 'numeric' => '%s harus berupa angka.')
        );
        $fv->set_rules('address', 'Alamat', 'trim|required|max_length[255]', $req);
        $fv->set_rules('village', 'Desa', 'trim|required|max_length[100]', $req);
        $fv->set_rules('district', 'Kecamatan', 'trim|required|max_length[100]', $req);
        $fv->set_rules('city', 'Kab/Kota', 'trim|required|max_length[100]', $req);

        $fv->set_rules('land_status', 'Status tanah', 'trim|required|max_length[100]', $req);
        $fv->set_rules('certificate_number', 'Nomor hak (sertifikat)', 'trim|max_length[100]');
        $fv->set_rules('certificate_date', 'Tanggal sertifikat', 'trim|callback_date_valid');
        $fv->set_rules('land_usage', 'Peruntukan (Penggunaan)', 'trim|required|max_length[255]', $req);

        $fv->set_rules('idmaster_unit', 'Unit penanggung jawab', 'trim|required|callback_ref_valid[master_unit.idmaster_unit]', $sel);
        $fv->set_rules('idmaster_condition', 'Kondisi', 'trim|required|callback_ref_valid[master_condition.idmaster_condition]', $sel);
        $fv->set_rules('description_asset', 'Keterangan', 'trim|max_length[2000]');

        $fv->set_rules('latitude', 'Latitude', 'trim|required|numeric|greater_than_equal_to[-90]|less_than_equal_to[90]', $req);
        $fv->set_rules('longitude', 'Longitude', 'trim|required|numeric|greater_than_equal_to[-180]|less_than_equal_to[180]', $req);
    }

    /** Relasi harus ada & aktif (kecuali itu nilai lama aset ini sendiri). Param: "tabel.kolom_pk". */
    public function ref_valid($value, $param)
    {
        if ($value === '' || $value === null) {
            return TRUE; // kosong ditangani aturan 'required'
        }
        list($table, $pk) = explode('.', $param);
        $keep = ($this->current && isset($this->current[$pk])) ? $this->current[$pk] : null;
        if ($this->Aset_kib_a_model->usable($table, $pk, $value, $keep, $table === 'master_product')) {
            return TRUE;
        }
        $this->form_validation->set_message('ref_valid', '%s tidak valid.');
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

    /** Kolom tabel asset. */
    private function collect_asset()
    {
        $in   = function ($k) { return $this->input->post($k, TRUE); };
        $date = $in('acquisition_date');
        $coord = function ($v) {
            $v = trim((string) $v);
            return $v === '' ? NULL : round((float) $v, 7);
        };
        $is_simas = $in('asset_source_type') === 'SIMAS';
        $product  = (int) $in('idmaster_product');

        return array(
            'asset_name'                  => $in('asset_name'),
            'idmaster_product'            => $product,
            'asset_source_type'           => $in('asset_source_type'),
            'simas_asset_number'          => $is_simas ? $this->nullable($in('simas_asset_number')) : NULL,
            'simas_register_number'       => $is_simas ? $this->nullable($in('simas_register_number')) : NULL,
            'acquisition_condition'       => $in('acquisition_condition'),
            'idmaster_acquisition_source' => (int) $in('idmaster_acquisition_source'),
            'acquisition_date'            => $date,
            'acquisition_year'            => (int) substr($date, 0, 4),   // tgl perolehan = tgl pembukuan
            'acquisition_value'           => (float) $in('acquisition_value'),
            'idmaster_condition'          => (int) $in('idmaster_condition'),
            'idmaster_unit'               => (int) $in('idmaster_unit'),
            'idmaster_building'           => NULL,
            'asset_usage_type'            => $this->Aset_kib_a_model->product_usage($product),
            'latitude'                    => $coord($in('latitude')),
            'longitude'                   => $coord($in('longitude')),
            'description_asset'           => $this->nullable($in('description_asset')),
        );
    }

    /** Kolom tabel asset_kib_a. */
    private function collect_kib()
    {
        $in = function ($k) { return $this->input->post($k, TRUE); };

        return array(
            'area_m2'            => (float) $in('area_m2'),
            'address'            => $in('address'),
            'village'            => $in('village'),
            'district'           => $in('district'),
            'city'               => $in('city'),
            'land_status'        => $this->nullable($in('land_status')),
            'certificate_number' => $this->nullable($in('certificate_number')),
            'certificate_date'   => $this->nullable($in('certificate_date')),
            'land_usage'         => $this->nullable($in('land_usage')),
        );
    }
}