<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Daftar menu SIMASET sesuai alur proses bisnis:
 * perencanaan -> penerimaan -> penatausahaan -> distribusi -> pemeliharaan -> penghapusan -> pelaporan.
 *
 * - key   : kunci hak akses (juga nama "page" di controller). Harus terdaftar di
 *           User::MENUS, User_role::$modules dan Role_model::MENUS.
 * - label : tulisan menu di sidebar.
 * - url   : segmen URL controller.
 * - icon  : nama ikon (daftar nama ada di views/layouts/sidebar_simaset.php). Kosong / tidak dikenal = 'file'.
 * - ready : TRUE bila halamannya sudah dibuat. Menu yang belum ready tidak ditampilkan.
 *
 * Konsep berubah? Cukup ubah file ini (judul grup, urutan, nama, ikon, tambah/hapus menu).
 */
$config['simaset_menu'] = array(
    array(
        'title' => 'PERENCANAAN & PENERIMAAN',
        'items' => array(
            array(
                'key' => 'perencanaan', 
                'label' => 'Perencanaan', 
                'url' => 'perencanaan', 
                'icon' => 'clipboard', 
                'ready' => FALSE
            ),
            array(
                'key' => 'penerimaan',  
                'label' => 'Penerimaan',  
                'url' => 'penerimaan',  
                'icon' => 'inbox',     
                'ready' => FALSE
            ),
        ),
    ),
    array(
        'title' => 'ASET',
        'items' => array(
            array(
                'key' => 'aset_semua', 
                'label' => 'Semua Aset',                        
                'url' => 'aset_semua', 
                'icon' => 'layers',       
                'ready' => FALSE
            ),
            array(
                'key' => 'aset_kib_a', 
                'label' => 'KIB A - Tanah',                     
                'url' => 'aset_kib_a', 
                'icon' => 'map',          
                'ready' => TRUE
            ),
            array(
                'key' => 'aset_kib_b', 
                'label' => 'KIB B - Peralatan & Mesin',         
                'url' => 'aset_kib_b', 
                'icon' => 'cpu',          
                'ready' => FALSE
            ),
            array(
                'key' => 'aset_kib_c', 
                'label' => 'KIB C - Gedung & Bangunan',         
                'url' => 'aset_kib_c', 
                'icon' => 'building',     
                'ready' => FALSE
            ),
            array(
                'key' => 'aset_kib_d', 
                'label' => 'KIB D - Jalan, Jaringan, Irigasi',  
                'url' => 'aset_kib_d', 
                'icon' => 'road',         
                'ready' => FALSE
            ),
            array(
                'key' => 'aset_kib_e', 
                'label' => 'KIB E - Aset Tetap Lainnya',        
                'url' => 'aset_kib_e', 
                'icon' => 'book',         
                'ready' => FALSE
            ),
            array(
                'key' => 'aset_kib_f', 
                'label' => 'KIB F - Konstruksi Dalam Pengerjaan',
                'url' => 'aset_kib_f', 
                'icon' => 'construction',
                'ready' => FALSE
            ),
            array(
                'key' => 'aset_atb',   
                'label' => 'Aset Tak Berwujud',                 
                'url' => 'aset_atb',   
                'icon' => 'code',         
                'ready' => FALSE
            ),
            array(
                'key' => 'penyusutan', 
                'label' => 'Penyusutan',                        
                'url' => 'penyusutan', 
                'icon' => 'trend-down',   
                'ready' => FALSE
            ),
        ),
    ),
    array(
        'title' => 'DISTRIBUSI',
        'items' => array(
            array(
                'key' => 'kir',        
                'label' => 'KIR',        
                'url' => 'kir',        
                'icon' => 'checklist', 
                'ready' => FALSE
            ),
            array(
                'key' => 'mutasi',     
                'label' => 'Mutasi',     
                'url' => 'mutasi',     
                'icon' => 'swap',      
                'ready' => FALSE
            ),
            array(
                'key' => 'peminjaman', 
                'label' => 'Peminjaman', 
                'url' => 'peminjaman', 
                'icon' => 'users',     
                'ready' => FALSE
            ),
        ),
    ),
    array(
        'title' => 'PEMELIHARAAN',
        'items' => array(
            array(
                'key' => 'kerusakan',     
                'label' => 'Kerusakan',                  
                'url' => 'kerusakan',     
                'icon' => 'alert', 
                'ready' => FALSE
            ),
            array(
                'key' => 'pemeliharaan',  
                'label' => 'Pemeliharaan',               
                'url' => 'pemeliharaan',  
                'icon' => 'wrench',
                'ready' => FALSE
            ),
            array(
                'key' => 'inventarisasi', 
                'label' => 'Inventarisasi (Stok Opname)',
                'url' => 'inventarisasi', 
                'icon' => 'scan',  
                'ready' => FALSE
            ),
        ),
    ),
    array(
        'title' => 'PENGHAPUSAN',
        'items' => array(
            array(
                'key' => 'penghapusan',    
                'label' => 'Penghapusan',    
                'url' => 'penghapusan',    
                'icon' => 'trash',   
                'ready' => FALSE
            ),
            array(
                'key' => 'aset_lain_lain', 
                'label' => 'Aset Lain-lain', 
                'url' => 'aset_lain_lain', 
                'icon' => 'archive', 
                'ready' => FALSE
            ),
        ),
    ),
    array(
        'title' => 'PELAPORAN',
        'items' => array(
            array(
                'key' => 'laporan', 
                'label' => 'Laporan', 
                'url' => 'laporan', 
                'icon' => 'chart', 
                'ready' => FALSE
            ),
        ),
    ),
);