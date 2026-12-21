<?php
use Xmf\Request;
use XoopsModules\Tadtools\AccessibilityFixer;
use XoopsModules\Tadtools\CategoryHelper;
use XoopsModules\Tadtools\FormValidator;
use XoopsModules\Tadtools\Jeditable;
use XoopsModules\Tadtools\SweetAlert2;
use XoopsModules\Tadtools\TadDataCenter;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_gphotos\Crawler;
use XoopsModules\Tad_gphotos\Tools;

/*-----------引入檔案區--------------*/
require_once __DIR__ . '/header.php';
$GLOBALS['xoopsOption']['template_main'] = 'tad_gphotos_index.tpl';
require_once XOOPS_ROOT_PATH . '/header.php';

/*-----------執行動作判斷區----------*/
$op       = Request::getString('op');
$album_sn = Request::getInt('album_sn');
$image_sn = Request::getInt('image_sn');
$csn      = Request::getInt('csn');

switch ($op) {

    //輸入表格
    case 'tad_gphotos_form':
        tad_gphotos_form($album_sn, $csn);
        break;

    //刪除資料
    case 'delete_tad_gphotos':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$GLOBALS['xoopsSecurity']->check()) {
            $error = implode('<br>', $GLOBALS['xoopsSecurity']->getErrors());
            redirect_header($_SERVER['PHP_SELF'], 3, $error ?: _TAD_PERMISSION_DENIED);
            exit;
        }
        delete_tad_gphotos($album_sn);
        header("location: {$_SERVER['PHP_SELF']}");
        exit;

    case 'tad_gphotos_list':
        tad_gphotos_list($csn);
        break;

    case 'tad_gphotos_show_one':
        tad_gphotos_show_one($album_sn);
        break;

    //新增資料
    case 'insert_tad_gphotos':
        $album_sn = insert_tad_gphotos();
        header("location: {$_SERVER['PHP_SELF']}?album_sn=$album_sn");
        exit;

    //更新資料
    case 'update_tad_gphotos':
        update_tad_gphotos($album_sn);
        header("location: {$_SERVER['PHP_SELF']}?album_sn=$album_sn");
        exit;

    //重新抓取
    case 're_get_tad_gphotos':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$GLOBALS['xoopsSecurity']->check()) {
            $error = implode('<br>', $GLOBALS['xoopsSecurity']->getErrors());
            redirect_header("{$_SERVER['PHP_SELF']}?album_sn={$album_sn}", 3, $error ?: _TAD_PERMISSION_DENIED);
            exit;
        }
        re_get_tad_gphotos($album_sn);
        header("location: {$_SERVER['PHP_SELF']}?album_sn=$album_sn");
        exit;

    //輸入表格
    case 'tad_gphotos_cate_form':
        tad_gphotos_cate_form($csn);
        break;

    //新增資料
    case 'insert_tad_gphotos_cate':
        $csn = insert_tad_gphotos_cate();
        header("location: {$_SERVER['PHP_SELF']}?csn=$csn");
        exit;

    //更新資料
    case 'update_tad_gphotos_cate':
        update_tad_gphotos_cate($csn);
        header("location: {$_SERVER['PHP_SELF']}?csn=$csn");
        exit;

    default:
        if (empty($album_sn)) {
            tad_gphotos_list($csn);
            $op = 'tad_gphotos_list';
        } else {
            $csn = tad_gphotos_show_one($album_sn);
            $op  = 'tad_gphotos_show_one';
        }

        $categoryHelper = new CategoryHelper('tad_gphotos_cate', 'csn', 'of_csn', 'title');
        $arr            = $categoryHelper->getCategoryPath($csn, 'tad_gphotos');
        $breadcrumb     = Utility::tad_breadcrumb($csn, $arr, 'index.php', 'csn', 'title');
        $xoopsTpl->assign('breadcrumb', $breadcrumb);

        break;

}

/*-----------秀出結果區--------------*/
$xoopsTpl->assign('toolbar', Utility::toolbar_bootstrap($interface_menu, false, $interface_icon));
$xoopsTpl->assign('now_op', $op);
$xoopsTpl->assign('tad_gphotos_adm', $tad_gphotos_adm);

$mod_css_ver = @filemtime(XOOPS_ROOT_PATH . '/modules/tad_gphotos/css/module.css') ?: 1;
$xoTheme->addStylesheet('modules/tad_gphotos/css/module.css?v=' . $mod_css_ver);
require_once XOOPS_ROOT_PATH . '/footer.php';

/*-----------功能函數區--------------*/

//以流水號秀出某筆tad_gphotos資料內容
function tad_gphotos_show_one($album_sn = '')
{
    global $xoopsDB, $xoopsTpl;

    if (empty($album_sn)) {
        return 0;
    } else {
        $album_sn = (int) $album_sn;
        add_tad_gphotos_counter($album_sn);
    }

    $myts = \MyTextSanitizer::getInstance();

    $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_gphotos') . '` WHERE `album_sn` =?';
    $result = Utility::query($sql, 'i', [$album_sn]) or Utility::web_error($sql, __FILE__, __LINE__);

    $all = $xoopsDB->fetchArray($result);
    if (!$all) {
        redirect_header($_SERVER['PHP_SELF'], 3, _MD_TADGPHOTOS_ALBUM_NOT_FOUND);
        exit;
    }

    //以下會產生這些變數： $album_sn, $album_id, $album_name, $album_url, $album_sort, $uid, $create_date, $csn
    foreach ($all as $k => $v) {
        $$k = $v;
    }

    //將 uid 編號轉換成使用者姓名（或帳號）
    $uid_name = XoopsUser::getUnameFromId($uid, 1);
    if (empty($uid_name)) {
        $uid_name = XoopsUser::getUnameFromId($uid, 0);
    }

    //過濾讀出的變數值
    // 正規化網址（移除多帳號登入的 /u/<序號>/ 段），不合法則不輸出連結
    $raw_album_url = Tools::normalize_google_photos_url((string) $album_url);
    $album_name    = $myts->htmlSpecialChars($album_name);
    $album_url     = $raw_album_url !== '' ? $myts->htmlSpecialChars($raw_album_url) : '';

    $can_manage = Tools::can_manage_album($uid, 'return');

    $xoopsTpl->assign('album_sn', (int) $album_sn);
    $xoopsTpl->assign('album_id', $myts->htmlSpecialChars((string) $album_id));
    $xoopsTpl->assign('album_name', $album_name);
    $xoopsTpl->assign('album_name_link', "<a href='{$_SERVER['PHP_SELF']}?album_sn={$album_sn}'>{$album_name}</a>");
    $xoopsTpl->assign('album_url', $album_url);
    $xoopsTpl->assign('album_sort', (int) $album_sort);
    $xoopsTpl->assign('uid', (int) $uid);
    $xoopsTpl->assign('uid_name', $myts->htmlSpecialChars((string) $uid_name));
    $xoopsTpl->assign('csn', (int) $csn);
    $xoopsTpl->assign('create_date', $create_date);
    $xoopsTpl->assign('can_manage_album', $can_manage);

    if ($can_manage) {
        $token      = $GLOBALS['xoopsSecurity']->createToken();
        $SweetAlert = new SweetAlert2();
        $SweetAlert->setVar('method', 'post');
        $SweetAlert->render('delete_tad_gphotos_func', "{$_SERVER['PHP_SELF']}?op=delete_tad_gphotos&XOOPS_TOKEN_REQUEST={$token}&album_sn=", 'album_sn');
        $xoopsTpl->assign('token_form', $GLOBALS['xoopsSecurity']->getTokenHTML());
    }

    $xoopsTpl->assign('action', $_SERVER['PHP_SELF']);

    $url_parts = explode('?key=', $raw_album_url, 2);
    $url       = $url_parts[0] ?? '';
    $key       = $url_parts[1] ?? '';
    tad_gphotos_images_list($album_sn, $url, $key, $album_name, $can_manage);

    if (Tools::chk_permission('return')) {
        Utility::get_jquery(true);
    }

    return (int) $csn;
}

//列出所有tad_gphotos資料
function tad_gphotos_list($csn = 0)
{
    global $xoopsDB, $xoopsTpl, $xoopsModuleConfig;

    $csn = (int) $csn;

    if (Tools::chk_permission('return')) {
        Utility::get_jquery(true);
    }

    $myts = \MyTextSanitizer::getInstance();

    // 取得分類
    $all_cate = [];
    $sql      = 'SELECT * FROM `' . $xoopsDB->prefix('tad_gphotos_cate') . '` WHERE `of_csn`=? ORDER BY `sort`';
    $result   = Utility::query($sql, 'i', [$csn]) or Utility::web_error($sql, __FILE__, __LINE__);

    while ($all = $xoopsDB->fetchArray($result)) {
        $albums            = get_tad_gphotos_cate_albums($all['csn']);
        $all['title']      = $myts->htmlSpecialChars((string) $all['title']);
        $all['albums']     = $albums;
        $all['albums_num'] = count($albums);
        $all_cate[]        = $all;
    }
    $xoopsTpl->assign('all_cate', $all_cate);

    $TadDataCenter = new TadDataCenter('tad_gphotos');
    $TadDataCenter->set_col('csn', $csn);
    $sort_kind = $TadDataCenter->getData('sort_kind', 0);

    $order = $sort_kind == 'title' ? 'ORDER BY `album_name`' : 'ORDER BY `album_sort`, `create_date` DESC';

    $sql = 'SELECT * FROM `' . $xoopsDB->prefix('tad_gphotos') . "` WHERE `csn`={$csn} {$order}";

    //Utility::getPageBar($原sql語法, 每頁顯示幾筆資料, 最多顯示幾個頁數選項);
    $PageBar = Utility::getPageBar($sql, 20, 10);
    $bar     = $PageBar['bar'];
    $sql     = $PageBar['sql'];
    $total   = $PageBar['total'];

    $result = $xoopsDB->query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

    $all_tad_gphotos = [];
    $album_sns       = [];
    $i               = 0;
    while ($all = $xoopsDB->fetchArray($result)) {
        $all_tad_gphotos[$i] = $all;
        foreach ($all as $k => $v) {
            $$k = $v;
        }

        //將 uid 編號轉換成使用者姓名（或帳號）
        $uid_name = XoopsUser::getUnameFromId($uid, 1);
        if (empty($uid_name)) {
            $uid_name = XoopsUser::getUnameFromId($uid, 0);
        }

        //過濾讀出的變數值
        $album_name                         = $myts->htmlSpecialChars($album_name);
        $album_url                          = $myts->htmlSpecialChars($album_url);
        $all_tad_gphotos[$i]['album_sn']    = (int) $album_sn;
        $all_tad_gphotos[$i]['album_id']    = $myts->htmlSpecialChars((string) $album_id);
        $all_tad_gphotos[$i]['album_name']  = $album_name;
        $all_tad_gphotos[$i]['album_url']   = $album_url;
        $all_tad_gphotos[$i]['uid']         = (int) $uid;
        $all_tad_gphotos[$i]['uid_name']    = $myts->htmlSpecialChars((string) $uid_name);
        $all_tad_gphotos[$i]['create_date'] = $create_date;
        $all_tad_gphotos[$i]['cover']       = [];
        $album_sns[]                        = (int) $album_sn;
        $i++;
    }

    // 批次查詢本頁相簿封面，減少 N+1 查詢
    if (!empty($album_sns)) {
        $covers = get_tad_gphotos_covers($album_sns);
        foreach ($all_tad_gphotos as $idx => $item) {
            $all_tad_gphotos[$idx]['cover'] = $covers[$item['album_sn']] ?? [];
        }
    }

    // 產生刪除確認與拖曳排序用 Token
    if (Tools::chk_permission('return')) {
        $ajax_token = $GLOBALS['xoopsSecurity']->createToken();
        $xoopsTpl->assign('ajax_token', $ajax_token);
        $SweetAlert = new SweetAlert2();
        $SweetAlert->setVar('method', 'post');
        $SweetAlert->render('delete_tad_gphotos_func', "{$_SERVER['PHP_SELF']}?op=delete_tad_gphotos&XOOPS_TOKEN_REQUEST={$ajax_token}&album_sn=", 'album_sn');
    }

    $xoopsTpl->assign('csn', $csn);
    $xoopsTpl->assign('bar', $bar);
    $xoopsTpl->assign('action', $_SERVER['PHP_SELF']);
    $xoopsTpl->assign('all_tad_gphotos', $all_tad_gphotos);

    $xoopsTpl->assign('img_height', (int) $xoopsModuleConfig['polaroid_height'] - 30);
    $xoopsTpl->assign('config', $xoopsModuleConfig);
}

// 批次取得多本相簿的封面照片
function get_tad_gphotos_covers(array $album_sns): array
{
    global $xoopsDB;
    $album_sns = array_values(array_unique(array_map('intval', $album_sns)));
    if (empty($album_sns)) {
        return [];
    }
    $in_sql = implode(',', $album_sns);
    $sql    = 'SELECT `album_sn`, `image_sn`, `image_url`, `image_description` FROM `' . $xoopsDB->prefix('tad_gphotos_images') . "` WHERE `album_sn` IN ({$in_sql})";
    $result = $xoopsDB->query($sql);
    if (!$result) {
        return [];
    }
    $by_album = [];
    while ($row = $xoopsDB->fetchArray($result)) {
        $by_album[(int) $row['album_sn']][] = $row;
    }
    $covers = [];
    foreach ($by_album as $asn => $rows) {
        $covers[$asn] = $rows[array_rand($rows)];
    }
    return $covers;
}

//tad_gphotos編輯表單
function tad_gphotos_form($album_sn = 0, $csn = 0)
{
    global $xoopsTpl, $xoopsUser;

    //判斷目前使用者是否有：建立相簿
    Tools::chk_permission();

    //抓取預設值
    if (!empty($album_sn)) {
        $DBV = get_tad_gphotos($album_sn);
        if (!$DBV) {
            redirect_header($_SERVER['PHP_SELF'], 3, _MD_TADGPHOTOS_ALBUM_NOT_FOUND);
            exit;
        }
        // 編輯既有相簿須為管理員或相簿擁有者
        Tools::can_manage_album($DBV['uid']);
    } else {
        $DBV = [];
    }

    $myts = \MyTextSanitizer::getInstance();

    //預設值設定

    //設定 album_sn 欄位的預設值
    $album_sn = !isset($DBV['album_sn']) ? (int) $album_sn : (int) $DBV['album_sn'];
    $xoopsTpl->assign('album_sn', $album_sn);
    //設定 album_id 欄位的預設值
    $album_id = !isset($DBV['album_id']) ? '' : $myts->htmlSpecialChars((string) $DBV['album_id']);
    $xoopsTpl->assign('album_id', $album_id);
    //設定 album_name 欄位的預設值
    $album_name = !isset($DBV['album_name']) ? '' : $myts->htmlSpecialChars((string) $DBV['album_name']);
    $xoopsTpl->assign('album_name', $album_name);
    //設定 album_url 欄位的預設值
    $album_url = !isset($DBV['album_url']) ? '' : $myts->htmlSpecialChars((string) $DBV['album_url']);
    $xoopsTpl->assign('album_url', $album_url);
    //設定 uid 欄位的預設值
    $user_uid = ($xoopsUser && is_object($xoopsUser)) ? (int) $xoopsUser->uid() : 0;
    $uid      = !isset($DBV['uid']) ? $user_uid : (int) $DBV['uid'];
    $xoopsTpl->assign('uid', $uid);
    //設定 create_date 欄位的預設值
    $create_date = !isset($DBV['create_date']) ? date("Y-m-d H:i:s") : $DBV['create_date'];
    $xoopsTpl->assign('create_date', $create_date);
    //設定 csn 欄位的預設值
    $csn = !isset($DBV['csn']) ? (int) $csn : (int) $DBV['csn'];
    $xoopsTpl->assign('csn', $csn);

    $op = empty($album_sn) ? "insert_tad_gphotos" : "update_tad_gphotos";

    $cate_options = get_tad_gphotos_cate_options('none', 'show', $csn, 0);
    $xoopsTpl->assign('cate_options', $cate_options);

    //套用formValidator驗證機制
    $formValidator = new FormValidator("#myForm", true);
    $formValidator->render();

    //加入Token安全機制
    include_once XOOPS_ROOT_PATH . "/class/xoopsformloader.php";
    $token      = new \XoopsFormHiddenToken();
    $token_form = $token->render();
    $xoopsTpl->assign("token_form", $token_form);
    $xoopsTpl->assign('action', $_SERVER["PHP_SELF"]);
    $xoopsTpl->assign('next_op', $op);
}

//以流水號取得某筆tad_gphotos資料
function get_tad_gphotos($album_sn = '')
{
    global $xoopsDB;

    if (empty($album_sn)) {
        return;
    }

    $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_gphotos') . '` WHERE `album_sn` = ?';
    $result = Utility::query($sql, 'i', [$album_sn]) or Utility::web_error($sql, __FILE__, __LINE__);

    $data = $xoopsDB->fetchArray($result);
    return $data;
}

//新增資料到tad_gphotos中
function insert_tad_gphotos()
{
    global $xoopsDB, $xoopsUser;

    //判斷目前使用者是否有：建立相簿
    Tools::chk_permission();

    //XOOPS表單安全檢查
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$GLOBALS['xoopsSecurity']->check()) {
        $error = implode('<br>', $GLOBALS['xoopsSecurity']->getErrors());
        redirect_header($_SERVER['PHP_SELF'], 3, $error ?: _TAD_PERMISSION_DENIED);
        exit;
    }

    $csn        = Request::getInt('csn', 0, 'POST');
    $album_url  = trim(Request::getString('album_url', '', 'POST'));
    $album_name = trim(Request::getString('album_name', '', 'POST'));
    $album_sort = $album_counter = 0;

    // 正規化網址（移除多帳號登入的 /u/<序號>/ 段）後再擷取與儲存
    $album_url = Tools::normalize_google_photos_url($album_url);
    if ($album_url === '') {
        redirect_header($_SERVER['PHP_SELF'] . '?op=tad_gphotos_form&csn=' . $csn, 3, _MD_TADGPHOTOS_INVALID_URL);
        exit;
    }

    //取得使用者編號（非管理員一律使用目前登入者 UID，禁止竄改）
    $uid = ($xoopsUser && is_object($xoopsUser)) ? (int) $xoopsUser->uid() : 0;
    if (Tools::is_admin()) {
        $post_uid = Request::getInt('uid', 0, 'POST');
        if ($post_uid > 0) {
            $uid = $post_uid;
        }
    }
    $create_date = date("Y-m-d H:i:s", xoops_getUserTimestamp(time()));

    require_once __DIR__ . '/vendor/autoload.php';
    $crawler = new Crawler();
    $album   = $crawler->getAlbum($album_url);
    if (!is_array($album)) {
        redirect_header($_SERVER['PHP_SELF'] . '?op=tad_gphotos_form&csn=' . $csn, 3, _MD_TADGPHOTOS_CRAWL_FAIL);
        exit;
    }

    $album_name = $album_name !== '' ? $album_name : (string) ($album['name'] ?? '');
    $album_id   = (string) ($album['id'] ?? '');

    $sql = 'INSERT INTO `' . $xoopsDB->prefix('tad_gphotos') . '` (`album_id`, `album_name`, `album_url`, `album_sort`, `album_counter`, `uid`, `create_date`, `csn`) VALUES (?, ?, ?, ?, ?, ?, ?, ?)';
    Utility::query($sql, 'sssiiisi', [$album_id, $album_name, $album_url, $album_sort, $album_counter, $uid, $create_date, $csn]) or Utility::web_error($sql, __FILE__, __LINE__);

    //取得最後新增資料的流水編號
    $album_sn = $xoopsDB->getInsertId();

    foreach ($album['images'] as $photo) {
        $photo['album_sn'] = $album_sn;
        insert_tad_gphotos_images($photo);
    }
    return $album_sn;
}

//新增tad_gphotos計數器
function add_tad_gphotos_counter($album_sn = '')
{
    global $xoopsDB;

    if (empty($album_sn)) {
        return;
    }

    $sql = 'UPDATE `' . $xoopsDB->prefix('tad_gphotos') . '`
    SET `album_counter` = `album_counter` + 1
    WHERE `album_sn` = ?';
    Utility::query($sql, 'i', [$album_sn]) or Utility::web_error($sql, __FILE__, __LINE__);

}

//更新tad_gphotos某一筆資料
function update_tad_gphotos($album_sn = '')
{
    global $xoopsDB, $xoopsUser;

    //XOOPS表單安全檢查
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$GLOBALS['xoopsSecurity']->check()) {
        $error = implode('<br>', $GLOBALS['xoopsSecurity']->getErrors());
        redirect_header($_SERVER['PHP_SELF'], 3, $error ?: _TAD_PERMISSION_DENIED);
        exit;
    }

    $album_sn = (int) $album_sn;
    $existing = get_tad_gphotos($album_sn);
    if (!$existing) {
        redirect_header($_SERVER['PHP_SELF'], 3, _MD_TADGPHOTOS_ALBUM_NOT_FOUND);
        exit;
    }

    // 驗證管理員或該相簿擁有者權限
    Tools::can_manage_album($existing['uid']);

    $album_name = trim(Request::getString('album_name', '', 'POST'));
    $album_url  = trim(Request::getString('album_url', '', 'POST'));
    $csn        = Request::getInt('csn', 0, 'POST');

    // 正規化網址（移除多帳號登入的 /u/<序號>/ 段）後再儲存
    $album_url = Tools::normalize_google_photos_url($album_url);
    if ($album_url === '') {
        redirect_header($_SERVER['PHP_SELF'] . '?op=tad_gphotos_form&album_sn=' . $album_sn, 3, _MD_TADGPHOTOS_INVALID_URL);
        exit;
    }

    // 非管理員維持原擁有者 UID，禁止透過表單竄改
    $uid = (int) $existing['uid'];
    if (Tools::is_admin()) {
        $post_uid = Request::getInt('uid', 0, 'POST');
        if ($post_uid > 0) {
            $uid = $post_uid;
        }
    }

    $sql = 'UPDATE `' . $xoopsDB->prefix('tad_gphotos') . '` SET `album_name` = ?, `album_url` = ?, `csn` = ?, `uid` = ? WHERE `album_sn` = ?';
    Utility::query($sql, 'ssiii', [$album_name, $album_url, $csn, $uid, $album_sn]) or Utility::web_error($sql, __FILE__, __LINE__);

    return $album_sn;
}

//隨機取得某相簿照片
function get_tad_gphotos_rand_image($album_sn = '')
{
    global $xoopsDB;

    $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_gphotos_images') . '` WHERE `album_sn` = ? ORDER BY RAND() LIMIT 0,1';
    $result = Utility::query($sql, 'i', [(int) $album_sn]) or Utility::web_error($sql, __FILE__, __LINE__);

    $data = $xoopsDB->fetchArray($result);
    return $data;
}

//新增資料到tad_gphotos_images中
function insert_tad_gphotos_images($photo = [])
{
    global $xoopsDB;

    //判斷目前使用者是否有：建立相簿
    Tools::chk_permission();

    $album_sn          = (int) ($photo['album_sn'] ?? 0);
    $image_id          = (string) ($photo['id'] ?? '');
    $image_width       = (int) ($photo['width'] ?? 0);
    $image_height      = (int) ($photo['height'] ?? 0);
    $image_url         = (string) ($photo['url'] ?? '');
    $image_description = AccessibilityFixer::of((string) ($photo['description'] ?? ''));

    $sql = 'REPLACE INTO `' . $xoopsDB->prefix('tad_gphotos_images') . '` (`album_sn`, `image_id`, `image_width`, `image_height`, `image_url`, `image_description`) VALUES (?, ?, ?, ?, ?, ?)';
    Utility::query($sql, 'isiiss', [$album_sn, $image_id, $image_width, $image_height, $image_url, $image_description]) or Utility::web_error($sql, __FILE__, __LINE__);

    //取得最後新增資料的流水編號
    $image_sn = $xoopsDB->getInsertId();

    return $image_sn;
}

//列出所有tad_gphotos_images資料
function tad_gphotos_images_list($album_sn = '', $url = "", $key = "", $album_name = "", $can_manage = false)
{
    global $xoopsDB, $xoopsTpl, $xoopsModuleConfig;

    $album_sn = (int) $album_sn;
    $myts     = \MyTextSanitizer::getInstance();

    $sql = 'SELECT * FROM `' . $xoopsDB->prefix('tad_gphotos_images') . "` WHERE `album_sn`={$album_sn}";

    $photos_number = !empty($xoopsModuleConfig['photos_number']) ? (int) $xoopsModuleConfig['photos_number'] : 48;
    //Utility::getPageBar($原sql語法, 每頁顯示幾筆資料, 最多顯示幾個頁數選項);
    $PageBar = Utility::getPageBar($sql, $photos_number, 10);
    $bar     = $PageBar['bar'];
    $sql     = $PageBar['sql'];
    $total   = (int) $PageBar['total'];

    $result = $xoopsDB->query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

    $all_tad_gphotos_images = [];
    $i                      = 0;

    $jeditable  = $can_manage ? new Jeditable() : null;
    $ajax_token = $can_manage ? $GLOBALS['xoopsSecurity']->createToken() : '';

    while ($all = $xoopsDB->fetchArray($result)) {
        $all_tad_gphotos_images[$i] = $all;
        foreach ($all as $k => $v) {
            $$k = $v;
        }

        //過濾讀出的變數值
        $image_description = $myts->displayTarea((string) $image_description, 0, 1, 0, 1, 1);
        $image_link        = ($url !== '' && $key !== '') ? "{$url}/photo/{$image_id}?key={$key}" : $image_url;

        $all_tad_gphotos_images[$i]['image_sn']          = (int) $image_sn;
        $all_tad_gphotos_images[$i]['album_sn']          = $album_name;
        $all_tad_gphotos_images[$i]['image_id']          = $myts->htmlSpecialChars((string) $image_id);
        $all_tad_gphotos_images[$i]['image_width']       = (int) $image_width;
        $all_tad_gphotos_images[$i]['image_height']      = (int) $image_height;
        $all_tad_gphotos_images[$i]['image_url']         = $myts->htmlSpecialChars((string) $image_url);
        $all_tad_gphotos_images[$i]['image_link']        = $myts->htmlSpecialChars((string) $image_link);
        $all_tad_gphotos_images[$i]['image_description'] = $image_description;
        $all_tad_gphotos_images[$i]['image_alt']         = trim(strip_tags($image_description)) !== ''
            ? $myts->htmlSpecialChars(trim(strip_tags($image_description)))
            : sprintf(_MD_TADGPHOTOS_PHOTO_OF, $album_name);

        if ($can_manage && $jeditable) {
            $jeditable->setTextCol('#gphoto' . (int) $image_sn, 'ajax.php', '100%', '24px', "{'image_sn': " . (int) $image_sn . ", 'op': 'save_title', 'XOOPS_TOKEN_REQUEST': '{$ajax_token}'}", '');
        }

        $i++;
    }
    if ($jeditable) {
        $jeditable->render();
    }

    $xoopsTpl->assign('bar', $bar);
    $xoopsTpl->assign('total', $total);
    $xoopsTpl->assign('image_total_text', sprintf(_MA_TADGPHOTOS_IMAGE_TOTAL, $total));
    $xoopsTpl->assign('action', $_SERVER['PHP_SELF']);
    $xoopsTpl->assign('all_tad_gphotos_images', $all_tad_gphotos_images);
    $xoopsTpl->assign('config', $xoopsModuleConfig);
    $xoopsTpl->assign('img_height', (int) $xoopsModuleConfig['polaroid_height'] - 30);
}

//取得tad_gphotos所有資料陣列
function get_tad_gphotos_all()
{
    global $xoopsDB;
    $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_gphotos') . '`';
    $result = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

    $data_arr = [];
    while ($data = $xoopsDB->fetchArray($result)) {
        $album_sn            = $data['album_sn'];
        $data_arr[$album_sn] = $data;
    }
    return $data_arr;
}

function re_get_tad_gphotos($album_sn)
{
    global $xoopsDB;

    $album_sn = (int) $album_sn;
    if (empty($album_sn)) {
        return;
    }

    $existing = get_tad_gphotos($album_sn);
    if (!$existing) {
        redirect_header($_SERVER['PHP_SELF'], 3, _MD_TADGPHOTOS_ALBUM_NOT_FOUND);
        exit;
    }

    // 驗證管理員或該相簿擁有者權限
    Tools::can_manage_album($existing['uid']);

    // 正規化網址（移除多帳號登入的 /u/<序號>/ 段）後再擷取
    $album_url = Tools::normalize_google_photos_url((string) ($existing['album_url'] ?? ''));
    if ($album_url === '') {
        redirect_header($_SERVER['PHP_SELF'] . '?album_sn=' . $album_sn, 3, _MD_TADGPHOTOS_INVALID_URL);
        exit;
    }

    require_once __DIR__ . '/vendor/autoload.php';
    $crawler = new Crawler();
    $album   = $crawler->getAlbum($album_url);
    if (!is_array($album)) {
        redirect_header($_SERVER['PHP_SELF'] . '?album_sn=' . $album_sn, 3, _MD_TADGPHOTOS_CRAWL_FAIL);
        exit;
    }

    $sql    = 'SELECT `image_id`, `image_description` FROM `' . $xoopsDB->prefix('tad_gphotos_images') . '` WHERE `album_sn`=?';
    $result = Utility::query($sql, 'i', [$album_sn]) or Utility::web_error($sql, __FILE__, __LINE__);

    // 記住原有相片說明
    $image_description_arr = [];
    while (list($image_id, $image_description) = $xoopsDB->fetchRow($result)) {
        $image_description_arr[$image_id] = $image_description;
    }

    delete_tad_gphotos_images($album_sn);

    foreach ($album['images'] as $photo) {
        $photo['album_sn']    = $album_sn;
        $image_id             = $photo['id'];
        $photo['description'] = AccessibilityFixer::of((string) ($image_description_arr[$image_id] ?? ''));
        insert_tad_gphotos_images($photo);
    }

    $sql = 'UPDATE `' . $xoopsDB->prefix('tad_gphotos') . '` SET `create_date` = NOW() WHERE `album_sn` =?';
    Utility::query($sql, 'i', [$album_sn]) or Utility::web_error($sql, __FILE__, __LINE__);
}

function get_tad_gphotos_cate_albums($csn = '0', $limit = 4)
{
    global $xoopsDB;

    $album_arr = [];
    $i         = 1;
    $sql       = 'SELECT b.album_sn, b.album_name, c.image_url FROM `' . $xoopsDB->prefix('tad_gphotos_cate') . '` as a
    JOIN `' . $xoopsDB->prefix('tad_gphotos') . '` as b ON a.csn = b.csn
    JOIN `' . $xoopsDB->prefix('tad_gphotos_images') . '` as c ON b.album_sn = c.album_sn
    WHERE a.csn = ? OR a.of_csn = ?
    GROUP BY b.album_sn
    ORDER BY rand()';

    $result = Utility::query($sql, 'ii', [$csn, $csn]) or Utility::web_error($sql, __FILE__, __LINE__);

    while (list($album_sn, $album_name, $image_url) = $xoopsDB->fetchRow($result)) {

        $album_arr[$i]['album_sn']   = $album_sn;
        $album_arr[$i]['album_name'] = $album_name;
        $album_arr[$i]['image_url']  = $image_url;
        $i++;
    }

    return $album_arr;
}
