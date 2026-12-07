<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Aset_kib_a_model extends CI_Model
{
    const KIB_CODE = 'A';

    /** Tabel master yang boleh dipakai sebagai relasi (whitelist agar nama tabel dari luar tidak dipercaya). */
    private $allowed = array(
        'master_product'            => 'idmaster_product',
        'master_unit'               => 'idmaster_unit',
        'master_condition'          => 'idmaster_condition',
        'master_acquisition_source' => 'idmaster_acquisition_source',
    );

    private $kib_id = null;

    /** ID master_kib untuk KIB A (dicari lewat kode 'A'). */
    public function kib_id()
    {
        if ($this->kib_id === null) {
            $row = $this->db->select('idmaster_kib')
                ->where('kib_code', self::KIB_CODE)->where('status', 1)->limit(1)
                ->get('master_kib')->row();
            $this->kib_id = $row ? (int) $row->idmaster_kib : 0;
        }
        return $this->kib_id;
    }

    private function base_query()
    {
        $kib_id = $this->kib_id();
        $this->db->select(
            't.idasset, t.asset_code, t.asset_name, t.idmaster_product, t.asset_source_type, '
            . 't.simas_asset_number, t.simas_register_number, t.acquisition_condition, t.idmaster_acquisition_source, '
            . 't.acquisition_date, t.acquisition_value, t.idmaster_condition, t.idmaster_unit, '
            . 't.latitude, t.longitude, t.description_asset, '
            . 'a.area_m2, a.address, a.village, a.district, a.city, a.land_status, '
            . 'a.certificate_number, a.certificate_date, a.land_usage, '
            . 'p.product_code, p.product_name, u.unit_name, c.condition_name'
        );
        $this->db->from('asset t');
        $this->db->join('asset_kib_a a', 'a.idasset = t.idasset AND a.status = 1', 'inner');
        $this->db->join('master_product p', 'p.idmaster_product = t.idmaster_product', 'left');
        $this->db->join('master_unit u', 'u.idmaster_unit = t.idmaster_unit', 'left');
        $this->db->join('master_condition c', 'c.idmaster_condition = t.idmaster_condition', 'left');
        $this->db->where('t.status', 1);
        $this->db->where('t.idmaster_kib', $kib_id);
    }

    public function all()
    {
        $this->base_query();
        $this->db->order_by('t.idasset', 'DESC');
        return $this->db->get()->result_array();
    }

    public function find($id)
    {
        $this->base_query();
        $this->db->where('t.idasset', (int) $id);
        $this->db->limit(1);
        return $this->db->get()->row_array();
    }

    /**
     * Pilihan dropdown: data aktif (+ nilai lama $keep walau sudah nonaktif).
     * Kolom hasil: id, code, name, is_active. $kib_only = batasi barang ke KIB A.
     */
    public function options($table, $pk, $code, $name, $keep = null, $kib_only = FALSE)
    {
        if (!isset($this->allowed[$table]) || $this->allowed[$table] !== $pk) {
            return array();
        }
        $kib_id = $kib_only ? $this->kib_id() : null;
        $this->db->select("$pk AS id, $code AS code, $name AS name, is_active", FALSE);
        $this->db->where('status', 1);
        if ($keep) {
            $this->db->group_start()->where('is_active', 1)->or_where($pk, (int) $keep)->group_end();
        } else {
            $this->db->where('is_active', 1);
        }
        if ($kib_only) {
            $this->db->where('idmaster_kib', $kib_id);
        }
        $this->db->order_by($name, 'ASC');
        return $this->db->get($table)->result_array();
    }

    /** Boleh dipakai bila ada, belum dihapus, dan aktif - atau sama dengan nilai lama aset yang diedit. */
    public function usable($table, $pk, $id, $keep_id = null, $kib_only = FALSE)
    {
        if (!isset($this->allowed[$table]) || $this->allowed[$table] !== $pk) {
            return FALSE;
        }
        $kib_id = $kib_only ? $this->kib_id() : null;
        $this->db->select('is_active')->where($pk, (int) $id)->where('status', 1);
        if ($kib_only) {
            $this->db->where('idmaster_kib', $kib_id);
        }
        $row = $this->db->limit(1)->get($table)->row();
        if (!$row) {
            return FALSE;
        }
        return (int) $row->is_active === 1 || ($keep_id !== null && (int) $keep_id === (int) $id);
    }

    /** Jenis penggunaan aset mengikuti jenis barang (SERVICE / NON_SERVICE). */
    public function product_usage($product_id)
    {
        $row = $this->db->select('service_type')->where('idmaster_product', (int) $product_id)->limit(1)->get('master_product')->row();
        return $row ? $row->service_type : 'NON_SERVICE';
    }

    /** Kode aset otomatis: AST-<tahun>-<6 digit urut>. Dipanggil di dalam transaksi. */
    private function next_code()
    {
        $prefix = 'AST-' . date('Y') . '-';
        $row = $this->db->query(
            'SELECT asset_code FROM asset WHERE asset_code LIKE ? ORDER BY asset_code DESC LIMIT 1 FOR UPDATE',
            array($prefix . '%')
        )->row();
        $n = $row ? ((int) substr($row->asset_code, strlen($prefix))) + 1 : 1;
        return $prefix . str_pad((string) $n, 6, '0', STR_PAD_LEFT);
    }

    private function audit_create($data)
    {
        $now  = date('Y-m-d H:i:s');
        $user = $this->session->userdata('user_nama');
        $data['created'] = $now;  $data['createdby'] = $user;
        $data['updated'] = $now;  $data['updatedby'] = $user;
        return $data;
    }

    private function audit_update($data)
    {
        $data['updated']   = date('Y-m-d H:i:s');
        $data['updatedby'] = $this->session->userdata('user_nama');
        return $data;
    }

    public function insert($asset, $kib)
    {
        $this->db->trans_start();

        $asset['asset_code']   = $this->next_code();
        $asset['idmaster_kib'] = $this->kib_id();
        $asset['asset_status'] = 'ACTIVE';
        $this->db->insert('asset', $this->audit_create($asset));
        $idasset = $this->db->insert_id();

        $kib['idasset'] = $idasset;
        $this->db->insert('asset_kib_a', $this->audit_create($kib));

        $this->db->trans_complete();
        return $this->db->trans_status() ? $idasset : FALSE;
    }

    public function update($id, $asset, $kib)
    {
        $this->db->trans_start();

        $this->db->where('idasset', (int) $id)->where('status', 1)->update('asset', $this->audit_update($asset));
        $this->db->where('idasset', (int) $id)->where('status', 1)->update('asset_kib_a', $this->audit_update($kib));

        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function delete($id)  // soft delete kedua tabel
    {
        $this->db->trans_start();

        $data = $this->audit_update(array('status' => 0));
        $this->db->where('idasset', (int) $id)->where('status', 1)->update('asset_kib_a', $data);
        $this->db->where('idasset', (int) $id)->where('status', 1)->update('asset', $data);

        $this->db->trans_complete();
        return $this->db->trans_status();
    }
}