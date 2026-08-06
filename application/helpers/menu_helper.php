<?php

if (!function_exists('get_horizontal_menu_session')) {

    function get_horizontal_menu_session($showheader = '', $applicationid = '', $group_id = '', $group_list = array(), $params = array()) {
        $ci = & get_instance();

        // Buang cache lama satu kali ketika struktur/filter menu berubah.
        $menu_cache_version = 'privilege-menu-v3';
        if ($ci->session->userdata('menu_cache_version') !== $menu_cache_version) {
            $ci->session->unset_userdata('a_list');
            $ci->session->unset_userdata('ul_first');
            $ci->session->unset_userdata('modulappmenu');
            $ci->session->unset_userdata('string_menu_html');
            $ci->session->set_userdata('menu_cache_version', $menu_cache_version);
        }
        
        if($ci->session->userdata('string_menu_html')){
            $ci->session->unset_userdata('string_menu_html');
            /*hanya untuk menghapus session yang sudah ada, seharusnya besok dihapus*/
        }

        $string_menu_html="";
        $ci->load->model('menu_model');
        $ci->load->model('administrasi/application_model');
        /* $list_app = $ci->application_model->get_all();*/

        $privileges = $ci->session->userdata('privileges');
        $privileges = explode("#", $privileges);

        /* start of create b_list array */
        if (is_array($group_list)) {
            $modulappmenu2 = array();
            $group_list = array_unique($group_list);
            $groupid_coma_separated = implode(',', $group_list);
        } else {
            $groupid_coma_separated = $group_id;
        }

        if($ci->session->userdata('a_list')){
            $a_list = $ci->session->userdata('a_list');
        }else{
            $a_list[] = array(
                'id' => 100,
                'parent' => 0,
                'val' => 'HOME',
                'action' => '/main/info_rs' ,
                'mm_ma_id' => 0
            );

            // $a_list[] = array(
            //     'id' => 100,
            //     'parent' => 0,
            //     'val' => 'VISI &amp; MISI RS',
            //     'action' => '/main/info_rs/visimisi' ,
            //     'mm_ma_id' => 0
            // );

            // $a_list[] = array(
            //     'id' => 101,
            //     'parent' => 0,
            //     'val' => 'INFORMASI',
            //     'action' => '',
            //     'mm_ma_id' => 0
            // );
            $infomenu = $ci->menu_model->get_info_menu();

            if (!empty($infomenu)) {
                foreach ($infomenu as $key) {
                    $valcontent = $key->mm_nama;
                    $a_list[] = array(
                        'id' => $key->mm_modulid,
                        'parent' => (!empty($key->mm_parent)) ? $key->mm_parent : 0,
                        'val' => $valcontent,
                        'action' => (!empty($key->mm_action)) ? $key->mm_action : 'javascript:void(o)'
                    );
                }
            }

            $add_where1 = "";
            if(IS_SIMETRISS_ONLINE){
                $add_where1 = " and mm.mm_ma_id in(
                                    select 
                                     mm.mm_ma_id
                                     from mst_modul mm 
                                     where mm.mm_isaktif = '1'
                                     and mm.mm_isallow_online = '1' 
                                 )
                                 and case when mm.mm_action is not null then mm.mm_isallow_online else '1' end = '1'";
            }

          $qry = "
                with recursive modul_hierarchy as (
                    -- anchor (level teratas)
                    select 
                        mm.mm_modulid as id,
                        mm.mm_parent as parent,
                        mm.mm_nama as val,
                        mm.mm_action as action,
                        mm.mm_ma_id,
                        mm.mm_urutan
                    from mst_modul mm
                    where mm.mm_isaktif = '1'
                    $add_where1
                    and mm.mm_modulid in (
                        select mst_modul_mm_id
                        from mst_modul
                        left join mst_privileges on mst_privileges.mst_modul_mm_id = mst_modul.mm_modulid
                        left join trans_action on trans_action.mst_privileges_mp_id = mst_privileges.mp_id
                        left join mst_group on mst_group.mg_id = trans_action.mst_group_mg_id
                        left join mst_application on mst_application.ma_id = mst_modul.mm_ma_id
                        where mst_modul.mm_isaktif = '1'
                        and mp_nama like 'V %'
                        and mst_application.ma_isaktif = '1'
                        and mst_group.mg_id in ($groupid_coma_separated)
                    )
                    --and (mm.mm_parent = '0' or mm.mm_parent is null)

                    union all

                    -- recursive ke atas: tambahkan parent dari modul yang
                    -- memang memiliki privilege V. Jangan mengambil seluruh
                    -- anak hanya karena parent-nya memiliki privilege.
                    select 
                        parent_module.mm_modulid as id,
                        parent_module.mm_parent as parent,
                        parent_module.mm_nama as val,
                        parent_module.mm_action as action,
                        parent_module.mm_ma_id,
                        parent_module.mm_urutan
                    from mst_modul parent_module
                    inner join modul_hierarchy child_module
                        on child_module.parent = parent_module.mm_modulid
                    where parent_module.mm_isaktif = '1'
                      and parent_module.mm_modulid <> 1000
                )
                select distinct
                    id,
                    parent,
                    val,
                    action,
                    mm_ma_id,
                    mm_urutan
                from modul_hierarchy
                order by mm_urutan asc;
                ";
                // echo '<pre>';var_dump($qry);echo '</pre>';die();
                $res = $ci->db->query($qry)->result_array();
            $a_list = array_merge($a_list,$res);

            $ci->session->set_userdata('a_list',$a_list);
        }
       
        if($ci->session->userdata('modulappmenu')){
            $modulappmenu = $ci->session->userdata('modulappmenu');
        }else{
            $modulappmenu = $ci->menu_model->get_modul_app_menu($groupid_coma_separated);
            $ci->session->set_userdata('modulappmenu',$modulappmenu);
        }
      

        $b_list = $a_list;

        switch ($showheader) {
            case 'hide':
            $a = '';
            $b = 'hide';
            break;
            case '':
            $a = 'hide';
            $b = '';
            break;
        }

        if($ci->session->userdata("ul_first")){
            $string_menu_html = $ci->session->userdata("ul_first");
        }else{
            $string_menu_html.='<ul class="nav navbar-nav">';

            $counta_list = count($a_list);
            for ($i = 0; $i < $counta_list; $i++) {
                if ($a_list[$i]['parent'] == 0) {
                    $id = $a_list[$i]['id'];
                    $child = get_horizontal_menu_child($a_list, $id);
                    if (!empty($child)) {
                        $string_menu_html.='<li class="dropdown yamm-fullwidth">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown"><b>' . $a_list[$i]['val'] . '</b>&nbsp;<b class="caret"></b></a>
                        ' . $child . '
                        </li>';
                    } else {
                        $string_menu_html.='<li>
                        <a href="' . site_url($a_list[$i]['action']) . '"><b>' . $a_list[$i]['val'] . '</b></a>
                        ' . $child . '
                        </li>';
                    }
                }
            }
            $string_menu_html.='</ul>';
            $ci->session->set_userdata("ul_first",$string_menu_html);
        }


        $string_menu_html.='<ul class="nav navbar-nav">';
        /* ini adalah block bagian membuat menu modul tidak hilang setelah dipilih.*/
        if (!empty($b_list)) {
            $countb_list = count($b_list);
            for ($i = 0; $i < $countb_list; $i++) {
                if ($b_list[$i]['parent'] == 1000) {
                    $id = $b_list[$i]['id'];
                    $child = get_horizontal_menu_child($b_list, $id, 'accordion');
                    if (!empty($child)) {
                        //get the show/hide status from the session
                        $hide = $ci->session->userdata('nav_menu_' . $b_list[$i]['mm_ma_id']);
                        //if session not set yet, hide the menu
                        if ($hide == '' && $b_list[$i]['mm_ma_id'] != $applicationid) {
                            $hide = 'hide';
                        }
                        $string_menu_html.='<li class="dropdown yamm-fullwidth ' . $hide . '" id="nav_menu_' . $b_list[$i]['mm_ma_id'] . '">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown"><b>' . $b_list[$i]['val'] . '</b>&nbsp;<b class="caret"></b>&nbsp;<button type="button" class="close remove_app_menu" aria-hidden="true">x</button></a>
                        ' . $child . '
                        </li>';
                    } else {
                        $string_menu_html.='<li class="hide nav_menu_' . $b_list[$i]['mm_ma_id'] . '">
                        <a href="'. site_url($b_list[$i]['action']) . '"><b>' . $b_list[$i]['val'] . '</b></a>
                        ' . $child . '
                        </li>';
                    }
                }
            }
        }
        $string_menu_html.='</ul>';

        $string_menu_html.='<ul class="nav navbar-nav dropdown pull-right action-button-app">';
        if($ci->session->userdata('manual_modul_link')){
            $manual_modul_link = $ci->session->userdata('manual_modul_link');
        }else{
            $manual_modul_link = $ci->menu_model->get_manual_modul();
            $ci->session->set_userdata('manual_modul_link',$manual_modul_link);
        }
        if (!empty($manual_modul_link)) {
            $string_menu_html.='<li id="container-header-help" class="dropdown">';
            $string_menu_html.='<a href="#" class="dropdown-toggle" data-toggle="dropdown" title="user manual aplikasi"><i class="fa fa-lg fa-question"></i><b class="caret"></b></a>';
            $string_menu_html.='<ul class="dropdown-menu">';
            $ma_nama = '';
            foreach ($manual_modul_link as $mmlkey => $mmlvalue) {
                if ($ma_nama !== $mmlvalue->ma_nama) {
                    $string_menu_html.='<li style="margin-top:10px"><a href="javascript:void()"><b>'.$mmlvalue->ma_nama.'</b></a></li>';
                    $ma_nama = $mmlvalue->ma_nama;
                }
                $string_menu_html.='<li><a href="' . base_url('uploads/manual/' . $mmlvalue->mmms_file) . '" target="_blank">-&nbsp;' . $mmlvalue->mmms_nama . '</a></li>';
            }
            $string_menu_html.='</ul>';
            $string_menu_html.='</li>';
        }
        if (!empty($modulappmenu)) {
            //show modul applikasi 
            $is_admin = $ci->session->userdata('isadmin');
            if (defined('fitur_notif_on_header') && FITUR_SEARCH_APP == true) {
                if (!empty($params['bs3'])) {
                    $string_menu_html.='<li id="container-header-notif" class="dropdown" style="position: relative;">
                        <a href="javascript:void(0)" class="bell" ><i class="fa fa-bell"></i></a>
                        <span class="badge"></span>
                        <div class="notif-list list-group">
                        </div>
                    </li>';
                } else {
                    $string_menu_html.='<li id="container-header-notif" class="dropdown" style="position: relative;">
                        <a href="javascript:void(0)" class="bell" ><i class="fa fa-bell"></i></a>
                        <span class="badge"></span>
                        <div class="notif-list list-group">
                        </div>
                    </li>';
                }
            }

            if (defined('FITUR_SEARCH_APP') && (FITUR_SEARCH_APP == 'all' || (FITUR_SEARCH_APP == 'admin_only' && $is_admin))) {
                if (!empty($params['bs3'])) {
                    $string_menu_html.='<li id="container-header-search-app" class="dropdown" style="position: relative;"><a href="javascript:void(0)" id="btn_main_menu_search_modul"><b><i class="fa fa-search"></i></b></a><div id="container_main_menu_search_modul" class="hide"><select id="keyword_main_menu_search_modul" class="form-control"></select></div></li>';
                } else {
                    $string_menu_html.='<li id="container-header-search-app" class="dropdown" style="position: relative;"><a href="javascript:void(0)" id="btn_main_menu_search_modul"><b><i class="fa fa-search"></i></b></a><div id="container_main_menu_search_modul" class="hide"><input type="text" id="keyword_main_menu_search_modul" class="form-control"></div></li>';
                }
            }
            $string_menu_html.='<li id="container-header-toggle" class="dropdown"><a id="toggle_button" href="javascript:void(0)"><i class="fa fa-expand"></i></a></li>
            <script>
            $(document).ready(function () {
                const elementClass = ".jumbotron.subhead";
                const storageKey = "headerVisibility";
                let isVisible = sessionStorage.getItem(storageKey);
                if (isVisible === null) {
                    isVisible = true;
                    sessionStorage.setItem(storageKey, isVisible);
                } else {
                    isVisible = isVisible === "true";
                }
                $(elementClass).toggle(isVisible);
                $("#toggleButton").click(function () {
                    const isCurrentlyVisible = $(elementClass).is(":visible");
                    $(elementClass).toggle(!isCurrentlyVisible); 
                    sessionStorage.setItem(storageKey, !isCurrentlyVisible); 
                });
            });
            </script>';
        }


        $string_menu_html.='</ul>';
        $string_menu_html.='<ul class="nav navbar-nav dropdown pull-right module-button-app">';
        if (!empty($modulappmenu)) {
            $string_menu_html.='<li class="dropdown" id="dropdown_modul_aplikasi"><a href="#" class="dropdown-toggle" data-toggle="dropdown"><b>MODUL APLIKASI</b><b class="caret"></b></a>';
            $string_menu_html.='<ul class="dropdown-menu">';
            foreach ($modulappmenu as $map) {
                $string_menu_html.='<li><a href="#" id="menu_' . $map->ma_id . '" class="nav_menu_aplikasi">' . $map->ma_nama . '</a></li>';
            }
            $string_menu_html.='</ul>';
            $string_menu_html.='</li>'; 
        }

        $string_menu_html.='<li id="container-header-logout" class="dropdown"><a href="javascript:void(0)" onclick="confirmLogout()" title="Logout"><i class="fa fa-sign-out hide"></i><b>LOGOUT</b></a></li>';


        $string_menu_html.='</ul>';

        
        echo $string_menu_html;

     }

}

if (!function_exists('get_horizontal_menu_child')) {

    function get_horizontal_menu_child($list, $id, $listtype = '') {
        $counta_list = count($list);
        $child = "";
        $row = $count_parent = 0;
        
        if (!empty($listtype) && $listtype == 'accordion') {
            //class "in" untuk membuat menu accordion terbuka - line 178
            for ($i = 0; $i < $counta_list; $i++) {
                if ($list[$i]['parent'] == $id) {
                    $count_parent++;
                }
            }
            for ($i = 0; $i < $counta_list; $i++) {
                if ($list[$i]['parent'] == $id) {
                    $row++;
                    $class_collapse = ($count_parent <= 3) ? 'in' : '';
                    $child .= '<div id="accordion' . $list[$i]['id'] . '" class="accordion span4">
                    <div class="accordion-group">
                    <div class="accordion-heading">
                    <a href="#collapse' . $list[$i]['id'] . '" data-parent="#accordion' . $list[$i]['id'] . '" data-toggle="collapse" class="accordion-toggle collapsed">' . $list[$i]['val'] . '</a>
                    </div>
                    <div class="accordion-body collapse '.$class_collapse.'" id="collapse' . $list[$i]['id'] . '">
                    <div class="accordion-inner">
                    ' . get_horizontal_sub_menu_child($list, $list[$i]['id']) . '
                    </div>
                    </div>
                    </div>
                    </div>';
                    if ($row % 3 === 0) {
                        $child .= '</div><div class="row-fluid show-grid">';
                    }
                }
            }
        } else {
            for ($i = 0; $i < $counta_list; $i++) {
                if ($list[$i]['parent'] == $id) {
                    $row++;
                    //check if submenu have sub sub menu
                    $sub_child = get_list_sub_modul($list[$i]['id']);
                    if (!empty($sub_child)) {
                        $child .= '<div id="accordion' . $list[$i]['id'] . '" class="accordion span4">
                        <div class="accordion-group">
                        <div class="accordion-heading">
                        <a href="#collapse' . $list[$i]['id'] . '" data-parent="#accordion' . $list[$i]['id'] . '" data-toggle="collapse" class="accordion-toggle collapsed">' . $list[$i]['val'] . '</a>
                        </div>
                        <div class="accordion-body collapse" id="collapse' . $list[$i]['id'] . '">
                        <div class="accordion-inner">';
                        foreach ($sub_child as $sc) {
                            $child .= '<a href="'. site_url($sc->mm_action) . '">' . $sc->mm_nama . '</a>';
                        }
                        $child .= '</div>
                        </div>
                        </div>
                        </div>';
                        // $child .= '<div class="span4">';
                        // $child .= '<a href="'.$list[$i]['action'].'">'.$list[$i]['val'].'</a>';
                        // foreach ($sub_child as $sc) {
                        //     $child .= '<a href="'.$sc->mm_action.'">'.$sc->mm_nama.'</a>';
                        // }
                        // $child .= '</div>';
                        if ($row % 3 === 0) {
                            $child .= '</div><div class="row-fluid show-grid">';
                        }
                    } else {
                        $child .= '<div class="span4"><a href="'. site_url($list[$i]['action']) .'">' . $list[$i]['val'] . '</a></div>';
                        if ($row % 3 === 0) {
                            $child .= '</div><div class="row-fluid show-grid">';
                        }
                    }
                }
            }
        }
        if (!empty($child)) {
            return '<ul class="dropdown-menu">
            <li>
            <div class="yamm-content">
            <div class="row-fluid show-grid">
            ' . $child . '
            </div>
            </div>
            </li>
            </ul>';
        }
    }

}

if (!function_exists('get_horizontal_sub_menu_child')) {

    function get_horizontal_sub_menu_child($list, $id) {
        $counta_list = count($list);
        $child = "";
        $row = 0;
        for ($i = 0; $i < $counta_list; $i++) {
            if ($list[$i]['parent'] == $id) {
                $row++;
                $child .= '<div class="span12"><a class="grandchildnav" data-maid="' . $list[$i]['mm_ma_id'] . '" href="' . site_url($list[$i]['action']) . '">&raquo; ' . $list[$i]['val'] . '</a></div>';
                if ($row % 1 === 0) {
                    $child .= '</div><div class="row-fluid row-menu">';
                }
            }
        }
        if ($child !== "") {
            return '<div class="row-fluid row-menu">
            ' . $child . '
            </div>';
        } else {
            return '<div class="row-fluid row-menu">
            <div class="span12"><a href="javascript:void()" class="grandchildnav">&nbsp;</a></div>
            </div>';
            // return '&nbsp;';
        }
    }

}

if (!function_exists('get_menu_tree')) {

    function get_menu_tree($showheader = '', $applicationid = '', $group_id = '') {
        $ci = & get_instance();
        $ci->load->model('menu_model');
        $ci->load->model('administrasi/application_model');
        /* $list_app = $ci->application_model->get_all();*/

        $privileges = $ci->session->userdata('privileges');
        $privileges = explode("#", $privileges);

        $menu = $ci->menu_model->get_all_menu();
        if (!empty($menu)) {
            foreach ($menu as $key) {
                $needle = $key->mm_ma_id . '_' . $key->mm_modulid . '_v';
                if (in_array($needle, $privileges) || $key->mm_parent == 0 || $key->mm_ma_id == '') {
                    if ($key->mm_parent == 0) {
                        $valcontent = '<span class="sideicon-' . preg_replace('/\s+/', '', $key->mm_nama) . '"><span>' . $key->mm_nama . '</span></span>';
                    } else {
                        $valcontent = $key->mm_nama;
                    }
                    $server = !empty($key->ma_server) ? prep_url($key->ma_server.'/'.index_page()) : site_url();
                    $a_list[] = array(
                        'id' => $key->mm_modulid,
                        'parent' => (!empty($key->mm_parent)) ? $key->mm_parent : 0,
                        // 'val' => (!empty($key->mm_action)) ? '<a style="white-space: nowrap;" href="/index.php'.$key->mm_action . '">' . $valcontent . '</a>' : '<a href="#">' . $valcontent . '</a>'
                        'val' => $valcontent,
                        'action' => $key->mm_action
                    );
                }
            }
        }

        // transform datastructure
        $sons = array();
        $nodes = array();
        if (!empty($a_list)) {
            foreach ($a_list as $i => $node) {
                if ($node['parent'] === 0)
                    $root[] = $node['id'];
                else
                // get list of sons per node
                    $sons[$node['parent']][] = $node['id'];
                // build array with ids as keys
                $nodes[$node['id']] = array('parent' => $node['parent'], 'val' => $node['val']);
            }
        }

        // build sidemap
        function sitemap($id, &$nodes, &$sons) {

            $retval = '<li>' . $nodes[$id]['val'];
            if (!empty($sons[$id]) && is_array($sons[$id])) {
                $retval .= '<ul>';
                foreach ($sons[$id] as $son) {
                    $retval .= sitemap($son, $nodes, $sons);
                }
                $retval .= '</ul>';
            }
            $retval .= '</li>';
            return $retval;
        }

        //get related menu from group application id
        if (!empty($applicationid)) {
            switch ($applicationid) {
                case '1': //apotik dan instalasi
                $moduliddefault = 800;
                break;

                case '2': //keuangan
                $moduliddefault = 950;
                break;

                case '3': //pelayanan
                $moduliddefault = 850;
                break;

                case '4': //pelayanan dan penunjang
                $moduliddefault = 750;
                break;

                case '5': //pembayaran
                $moduliddefault = 700;
                break;

                case '6': //registrasi
                $moduliddefault = 650;
                break;

                case '7': //sumber daya manusia
                $moduliddefault = 900;
                break;

                case '9': //sumber daya manusia
                $moduliddefault = 1200;
                break;

                default:
                $moduliddefault = '';
                break;
            }

            $relatedmenu = $ci->menu_model->get_transaction_menu($applicationid);
            if (!empty($relatedmenu)) {
                foreach ($relatedmenu as $keyrel) {
                    $needle = $keyrel->mm_ma_id . '_' . $keyrel->mm_modulid . '_v';
                    if (in_array($needle, $privileges) || $keyrel->mm_modulid == $moduliddefault) {
                        if ($keyrel->mm_parent == 1000) {
                            $valcontent = '<span class="sideicon-' . preg_replace('/\s+/', '', $keyrel->mm_nama) . '"><span>' . $keyrel->mm_nama . '</span></span>';
                        } else {
                            $valcontent = $keyrel->mm_nama;
                        }
                        $server = !empty($keyrel->ma_server) ? prep_url($keyrel->ma_server.'/'.index_page()) : site_url();
                        $r_list[] = array(
                            'id' => $keyrel->mm_modulid,
                            'parent' => (!empty($keyrel->mm_parent)) ? $keyrel->mm_parent : 0,
                            // 'val' => (!empty($keyrel->mm_action)) ? '<a style="white-space: nowrap;" href="/index.php'.$keyrel->mm_action . '">' . $valcontent . '</a>' : '<a href="#">' . $valcontent . '</a>'
                            'val' => $valcontent,
                            'action' => $keyrel->mm_action
                        );
                    }
                }
            }

            // transform datastructure
            $relsons = array();
            $relnodes = array();
            if (!empty($r_list)) {
                foreach ($r_list as $i => $relnode) {
                    if ($relnode['parent'] == 1000)
                        $relroot[] = $relnode['id'];
                    else
                    // get list of sons per node
                        $relsons[$relnode['parent']][] = $relnode['id'];
                    // build array with ids as keys
                    $relnodes[$relnode['id']] = array('parent' => $relnode['parent'], 'val' => $relnode['val']);
                }
            }
        }

        $modulappmenu = $ci->menu_model->get_modul_app_menu($group_id);
        if (!empty($modulappmenu)) {
            $modulmenu = '<li><a href="#"><span class="sideicon-modulapp"><span>modul aplikasi</span></span></a>';
            $modulmenu .= '<ul>';
            foreach ($modulappmenu as $map) {
                $modulmenu .= '<li><a style="white-space: nowrap;" href="' . site_url('/main/setmodul/') . $map->ma_id . '">' . $map->ma_nama . '</a></li>';
            }
            $modulmenu .= '</ul>';
            $modulmenu .= '</li>';
            $modulmenu .= '<li><a href="' . site_url('main/logout') . '"><span class="sideicon-logout"><span>logout</span></span></a></li>';
        }

        switch ($showheader) {
            case 'hide':
            $a = '';
            $b = 'hide';
            break;
            case '':
            $a = 'hide';
            $b = '';
            break;
        }


        echo '<div id="topmenu-anchor"></div>';
    }

}


if (!function_exists('get_mega_menu')) {

    function get_mega_menu($showheader = '', $applicationid = '', $group_id = '') {
        $ci = & get_instance();
        $ci->load->model('menu_model');
        $ci->load->model('administrasi/application_model');
        $list_app = $ci->application_model->get_all();

        $privileges = $ci->session->userdata('privileges');
        $privileges = explode("#", $privileges);

        $menu = $ci->menu_model->get_all_menu();
        if (!empty($menu)) {
            foreach ($menu as $key) {
                $needle = $key->mm_ma_id . '_' . $key->mm_modulid . '_v';
                if (in_array($needle, $privileges) || $key->mm_parent == 0 || $key->mm_ma_id == '') {
                    if ($key->mm_parent == 0) {
                        $valcontent = $key->mm_nama;
                    } else {
                        $valcontent = $key->mm_nama;
                    }
                    $a_list[] = array(
                        'id' => $key->mm_modulid,
                        'parent' => (!empty($key->mm_parent)) ? $key->mm_parent : 0,
                        'val' => (!empty($key->mm_nama)) ? $key->mm_nama : '#',
                        'action' => (!empty($key->mm_action)) ? $key->mm_action : '#'
                    );
                }
            }
        }

        echo '<div class="accordion" id="collapsible_menu">';
        $counta_list = count($a_list);
        for ($i = 0; $i < $counta_list; $i++) {
            if ($a_list[$i]['parent'] == 0) {
                $id = $a_list[$i]['id'];
                echo '<div class="accordion-group">
                <div class="accordion-heading">
                <a class="accordion-toggle" data-toggle="collapse" href="#collapse' . $id . '" data-parent="#collapsible_menu">' . $a_list[$i]['val'] . '</a>
                </div>
                <div id="collapse' . $id . '" class="accordion-body collapse">
                <div class="accordion-inner">
                <div class="row-fluid">
                ' . get_mega_menu_child($a_list, $id) . '
                </div>
                </div>
                </div>
                </div>';
            }
        }
        echo '</div>';
    }

}

if (!function_exists('get_mega_menu_child')) {

    function get_mega_menu_child($a_list, $id) {
        $counta_list = count($a_list);
        $child = "";
        $row = 0;
        for ($i = 0; $i < $counta_list; $i++) {
            if ($a_list[$i]['parent'] == $id) {
                $row++;
                $child .= '<div class="span3"><a href="' . site_url($a_list[$i]['action']) . '">' . $a_list[$i]['val'] . '</a></div>';
                if ($row % 4 === 0) {
                    $child .= '</div><div class="row-fluid">';
                }
            }
        }
        return $child;
    }

}
?>
