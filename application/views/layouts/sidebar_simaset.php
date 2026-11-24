<?php
/**
 * Grup menu SIMASET (dibaca dari application/config/simaset_menu.php).
 * Hanya menu yang "ready" dan boleh diakses user yang tampil; grup tanpa menu tampil disembunyikan.
 */
$this->config->load('simaset_menu', FALSE, TRUE);
$simaset_groups = $this->config->item('simaset_menu');
if (!is_array($simaset_groups)) { $simaset_groups = array(); }

$group_icon = '<path fill-rule="evenodd" clip-rule="evenodd" d="M5.99915 10.2451C6.96564 10.2451 7.74915 11.0286 7.74915 11.9951V12.0051C7.74915 12.9716 6.96564 13.7551 5.99915 13.7551C5.03265 13.7551 4.24915 12.9716 4.24915 12.0051V11.9951C4.24915 11.0286 5.03265 10.2451 5.99915 10.2451ZM17.9991 10.2451C18.9656 10.2451 19.7491 11.0286 19.7491 11.9951V12.0051C19.7491 12.9716 18.9656 13.7551 17.9991 13.7551C17.0326 13.7551 16.2491 12.9716 16.2491 12.0051V11.9951C16.2491 11.0286 17.0326 10.2451 17.9991 10.2451ZM13.7491 11.9951C13.7491 11.0286 12.9656 10.2451 11.9991 10.2451C11.0326 10.2451 10.2491 11.0286 10.2491 11.9951V12.0051C10.2491 12.9716 11.0326 13.7551 11.9991 13.7551C12.9656 13.7551 13.7491 12.9716 13.7491 12.0051V11.9951Z" fill=""/>';

// Pustaka ikon (viewBox 24x24, garis; warna mengikuti class menu-item-icon-*). Tambah ikon baru di sini.
$icons = array(
    'file'         => '<path d="M7.5 3.5h6L18 8v11a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 6 19V5a1.5 1.5 0 0 1 1.5-1.5Z"/><path d="M13.5 3.5V8H18"/>',
    'clipboard'    => '<rect x="5" y="4.5" width="14" height="16" rx="2"/><path d="M9 3.5h6v3H9zM9 11h6M9 15h4"/>',
    'inbox'        => '<path d="M4 13.5V18a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-4.5M12 4v8m0 0-3-3m3 3 3-3"/><path d="M4 13.5h4.5l1 2h5l1-2H20"/>',
    'layers'       => '<path d="m12 3.5 8.5 4.5-8.5 4.5L3.5 8 12 3.5Z"/><path d="m3.5 12 8.5 4.5 8.5-4.5M3.5 16l8.5 4.5 8.5-4.5"/>',
    'map'          => '<path d="M3.5 6.5 9 4l6 2.5 5.5-2.5v13L15 20l-6-2.5-5.5 2.5v-13Z"/><path d="M9 4v13.5M15 6.5V20"/>',
    'cpu'          => '<rect x="7" y="7" width="10" height="10" rx="1.5"/><path d="M10 3.5V7M14 3.5V7M10 17v3.5M14 17v3.5M3.5 10H7M3.5 14H7M17 10h3.5M17 14h3.5"/>',
    'building'     => '<path d="M5 20.5V5.5A1.5 1.5 0 0 1 6.5 4h7A1.5 1.5 0 0 1 15 5.5v15M15 10h2.5a1.5 1.5 0 0 1 1.5 1.5v9M3.5 20.5h17M8.5 8h3M8.5 12h3M8.5 16h3"/>',
    'road'         => '<path d="M8 3.5 5 20.5M16 3.5l3 17M12 4v3M12 10.5v3M12 17v3"/>',
    'book'         => '<path d="M5 5.5A1.5 1.5 0 0 1 6.5 4H19v13.5H6.5A1.5 1.5 0 0 0 5 19V5.5Z"/><path d="M5 19a1.5 1.5 0 0 0 1.5 1.5H19v-3"/>',
    'construction' => '<rect x="4" y="13" width="16" height="7.5" rx="1"/><path d="M7 13V9.5h10V13M9.5 9.5v-3h5v3M8 16.75h.01M12 16.75h.01M16 16.75h.01"/>',
    'code'         => '<path d="m9 8-4 4 4 4M15 8l4 4-4 4M13 6l-2 12"/>',
    'trend-down'   => '<path d="m3.5 7 6 6 3.5-3.5 7.5 7.5M14.5 17h6v-6"/>',
    'checklist'    => '<rect x="5" y="4" width="14" height="16.5" rx="2"/><path d="m8.5 10 1.5 1.5 3-3M8.5 16h7"/>',
    'swap'         => '<path d="M4 8h14.5m0 0-3-3m3 3-3 3M20 16H5.5m0 0 3-3m-3 3 3 3"/>',
    'users'        => '<path d="M16 19.5v-1a3.5 3.5 0 0 0-3.5-3.5h-4A3.5 3.5 0 0 0 5 18.5v1M10.5 12a3.25 3.25 0 1 0 0-6.5 3.25 3.25 0 0 0 0 6.5ZM19 19.5v-1a3.5 3.5 0 0 0-2.5-3.35M14.5 5.65a3.25 3.25 0 0 1 0 6.2"/>',
    'alert'        => '<path d="M12 4 3.5 19h17L12 4Z"/><path d="M12 10v4M12 16.5v.01"/>',
    'wrench'       => '<path d="M14.5 6.5a4 4 0 0 0-5 5l-6 6a1.8 1.8 0 0 0 2.5 2.5l6-6a4 4 0 0 0 5-5l-2.5 2.5-2-.5-.5-2 2.5-2.5Z"/>',
    'scan'         => '<path d="M4 8V6a2 2 0 0 1 2-2h2M16 4h2a2 2 0 0 1 2 2v2M20 16v2a2 2 0 0 1-2 2h-2M8 20H6a2 2 0 0 1-2-2v-2M4 12h16"/>',
    'trash'        => '<path d="M5 7h14M9.5 7V5.5A1.5 1.5 0 0 1 11 4h2a1.5 1.5 0 0 1 1.5 1.5V7M7 7l.8 11.2A2 2 0 0 0 9.8 20h4.4a2 2 0 0 0 2-1.8L17 7M10 11v5M14 11v5"/>',
    'archive'      => '<rect x="3.5" y="4.5" width="17" height="4" rx="1"/><path d="M5 8.5V18a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8.5M10 12.5h4"/>',
    'chart'        => '<path d="M4 20.5h16M7 17v-5M12 17V7M17 17v-8"/>',
);

foreach ($simaset_groups as $group):
    $visible = array();
    foreach ($group['items'] as $it) {
        if (!empty($it['ready']) && !empty($menu_access[$it['key']])) {
            $visible[] = $it;
        }
    }
    if (!$visible) { continue; }
?>
        <!-- <?= html_escape($group['title']) ?> -->
        <div>
            <h3 class="mb-4 text-xs leading-5 text-gray-400 uppercase">
                <span class="menu-group-title" :class="sidebarToggle ? 'xl:hidden' : ''"><?= html_escape($group['title']) ?></span>
                <svg :class="sidebarToggle ? 'lg:block hidden' : 'hidden'" class="mx-auto fill-current menu-group-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><?= $group_icon ?></svg>
            </h3>

            <ul class="mb-6 flex flex-col gap-1">
                <?php foreach ($visible as $it):
                    $k    = html_escape($it['key']);
                    $name = (!empty($it['icon']) && isset($icons[$it['icon']])) ? $it['icon'] : 'file';
                ?>
                    <li>
                        <a href="<?= site_url($it['url']) ?>" data-menu-nav class="menu-item group" :class="page === '<?= $k ?>' ? 'menu-item-active' : 'menu-item-inactive'">
                            <svg :class="page === '<?= $k ?>' ? 'menu-item-icon-active' : 'menu-item-icon-inactive'" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none"><?= $icons[$name] ?></g></svg>
                            <span class="menu-item-text" :class="sidebarToggle ? 'xl:hidden' : ''"><?= html_escape($it['label']) ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

<?php endforeach; ?>