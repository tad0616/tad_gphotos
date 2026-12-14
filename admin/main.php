<?php
use Xmf\Request;
use XoopsModules\Tadtools\CategoryHelper;
use XoopsModules\Tadtools\SweetAlert2;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tadtools\Ztree;
/*-----------引入檔案區--------------*/
$xoopsOption['template_main'] = 'tad_gphotos_admin.tpl';
require_once __DIR__ . '/header.php';
require_once dirname(__DIR__) . '/function.php';

/*-----------執行動作判斷區----------*/
$op       = Request::getString('op');
$csn      = Request::getInt('csn');
$album_sn = Request::getInt('album_sn');

switch ($op) {

    //新增資料
    case 'insert_tad_gphotos_cate':
        $csn = insert_tad_gphotos_cate();
        header("location: {$_SERVER['PHP_SELF']}");
        exit;

    //更新資料
    case 'update_tad_gphotos_cate':
        update_tad_gphotos_cate($csn);
        header("location: {$_SERVER['PHP_SELF']}");
        exit;

    //刪除分類資料
    case 'delete_tad_gphotos_cate':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$GLOBALS['xoopsSecurity']->check()) {
            $error = implode('<br>', $GLOBALS['xoopsSecurity']->getErrors());
            redirect_header($_SERVER['PHP_SELF'], 3, $error ?: _TAD_PERMISSION_DENIED);
            exit;
        }
        delete_tad_gphotos_cate($csn);
        header("location: {$_SERVER['PHP_SELF']}");
        exit;

    //刪除相簿資料
    case 'delete_tad_gphotos':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$GLOBALS['xoopsSecurity']->check()) {
            $error = implode('<br>', $GLOBALS['xoopsSecurity']->getErrors());
            redirect_header($_SERVER['PHP_SELF'], 3, $error ?: _TAD_PERMISSION_DENIED);
            exit;
        }
        delete_tad_gphotos($album_sn);
        header("location: {$_SERVER['PHP_SELF']}");
        exit;

    //輸入表格
    case 'tad_gphotos_add_cate_form':
        list_tad_gphotos_cate_tree($csn);
        tad_gphotos_cate_form($csn);
        if ($csn) {
            $categoryHelper = new CategoryHelper('tad_gphotos_cate', 'csn', 'of_csn', 'title');
            $cate           = $categoryHelper->getCategory($csn, 'tad_gphotos');
            if (is_array($cate)) {
                $sub_cate_count          = isset($cate['sub_cate']) && is_array($cate['sub_cate']) ? count($cate['sub_cate']) : 0;
                $cate['sub_cate_count']  = $sub_cate_count;
                $cate['cannot_del']      = (($cate['count'] ?? 0) > 0 || $sub_cate_count > 0);
                $cate['cannot_del_tip']  = sprintf(_MA_TADGPHOTOS_HAVE_SOMETHING, $sub_cate_count, (int) ($cate['count'] ?? 0));
                $xoopsTpl->assign('cate', $cate);
            }
        }
        break;

    //預設動作
    default:
        list_tad_gphotos_cate_tree($csn);
        list_tad_gphoto($csn);
        $op = 'list_tad_gphotos_cate';
        break;

}

/*-----------秀出結果區--------------*/
$xoopsTpl->assign("now_op", $op);
$xoopsTpl->assign('tad_gphotos_adm', $tad_gphotos_adm);
require_once __DIR__ . '/footer.php';

/*-----------function區--------------*/

//取得tad_gphotos_cate無窮分類列表
function list_tad_gphotos_cate_tree($show_csn = 0)
{
    global $xoopsTpl, $xoopsDB;
    $categoryHelper = new CategoryHelper('tad_gphotos_cate', 'csn', 'of_csn', 'title');
    $path           = $categoryHelper->getCategoryPath($show_csn, 'tad_gphotos');
    $path_arr       = array_keys($path);
    $count          = $categoryHelper->getCategoryCount('tad_gphotos');

    $sql    = 'SELECT `csn`, `of_csn`, `title` FROM `' . $xoopsDB->prefix('tad_gphotos_cate') . '` ORDER BY `sort`';
    $result = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);
    $data[] = "{ id:0, pId:0, name:'All', url:'main.php', target:'_self', open:true}";
    while (list($csn, $of_csn, $title) = $xoopsDB->fetchRow($result)) {
        $csn             = (int) $csn;
        $of_csn          = (int) $of_csn;
        $font_style      = $show_csn == $csn ? ", font:{'background-color':'#fff3cd', 'color':'#212529'}" : '';
        $open            = in_array($csn, $path_arr) ? 'true' : 'false';
        $display_counter = empty($count[$csn]) ? '' : " ({$count[$csn]})";
        $node_name       = json_encode((string) $title . $display_counter, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
        $data[]          = "{ id:{$csn}, pId:{$of_csn}, name:{$node_name}, url:'main.php?csn={$csn}', target:'_self', open:{$open} {$font_style}}";
    }
    $json = implode(',', $data);

    $Ztree      = new Ztree('link_tree', $json, 'save_drag.php', 'save_sort.php', 'of_csn', 'csn');
    $ztree_code = $Ztree->render();
    $xoopsTpl->assign('ztree_code', $ztree_code);
}

//秀出所有分類及相簿
function list_tad_gphoto($csn = 0)
{
    global $xoopsDB, $xoopsTpl;

    $csn     = (int) $csn;
    $and_csn = !empty($csn) ? "AND `csn`={$csn}" : '';
    $sql     = 'SELECT * FROM `' . $xoopsDB->prefix('tad_gphotos') . "` WHERE 1 {$and_csn} ORDER BY `album_sort`";
    //getPageBar($原sql語法, 每頁顯示幾筆資料, 最多顯示幾個頁數選項);
    $PageBar        = Utility::getPageBar($sql, 10, 10);
    $bar            = $PageBar['bar'];
    $sql            = $PageBar['sql'];
    $total          = (int) $PageBar['total'];
    $result         = $xoopsDB->query($sql) or Utility::web_error($sql, __FILE__, __LINE__);
    $i              = 0;
    $gphotos        = [];
    $album_sns      = [];
    $categoryHelper = new CategoryHelper('tad_gphotos_cate', 'csn', 'of_csn', 'title');
    while (false !== ($data = $xoopsDB->fetchArray($result))) {
        $gphotos[$i]              = $data;
        $gphotos[$i]['cate']      = $categoryHelper->getCategory($data['csn'], 'tad_gphotos');
        $gphotos[$i]['photo_num'] = 0;
        $album_sns[]              = (int) $data['album_sn'];
        $i++;
    }

    // 批次統計本頁相簿相片數，避免 N+1 查詢
    if (!empty($album_sns)) {
        $in_sql    = implode(',', array_unique($album_sns));
        $count_sql = 'SELECT `album_sn`, COUNT(*) AS `cnt` FROM `' . $xoopsDB->prefix('tad_gphotos_images') . "` WHERE `album_sn` IN ({$in_sql}) GROUP BY `album_sn`";
        $count_res = $xoopsDB->query($count_sql);
        $num_map   = [];
        if ($count_res) {
            while ($row = $xoopsDB->fetchArray($count_res)) {
                $num_map[(int) $row['album_sn']] = (int) $row['cnt'];
            }
        }
        foreach ($gphotos as $idx => $item) {
            $gphotos[$idx]['photo_num'] = $num_map[(int) $item['album_sn']] ?? 0;
        }
    }

    $xoopsTpl->assign('gphotos', $gphotos);
    $xoopsTpl->assign('bar', $bar);
    $xoopsTpl->assign('total', $total);
    $cate = '';
    if ($csn) {
        $cate = $categoryHelper->getCategory($csn, 'tad_gphotos');
        if (is_array($cate)) {
            $sub_cate_count         = isset($cate['sub_cate']) && is_array($cate['sub_cate']) ? count($cate['sub_cate']) : 0;
            $cate['sub_cate_count'] = $sub_cate_count;
            $cate['cannot_del']     = (($cate['count'] ?? 0) > 0 || $sub_cate_count > 0);
            $cate['cannot_del_tip'] = sprintf(_MA_TADGPHOTOS_HAVE_SOMETHING, $sub_cate_count, (int) ($cate['count'] ?? 0));
        }
    }
    $xoopsTpl->assign('cate', $cate);
    $xoopsTpl->assign('csn', $csn);

    Utility::get_jquery(true);

    $token = $GLOBALS['xoopsSecurity']->createToken();
    $xoopsTpl->assign('ajax_token', $token);

    $SweetAlert = new SweetAlert2();
    $SweetAlert->setVar('method', 'post');
    $SweetAlert->render('delete_tad_gphotos_cate_func', "main.php?op=delete_tad_gphotos_cate&XOOPS_TOKEN_REQUEST={$token}&csn=", 'csn');

    //刪除相簿
    $SweetAlert2 = new SweetAlert2();
    $SweetAlert2->setVar('method', 'post');
    $SweetAlert2->render('delete_tad_gphotos_func', "main.php?op=delete_tad_gphotos&XOOPS_TOKEN_REQUEST={$token}&album_sn=", 'album_sn');
}

function delete_tad_gphotos_cate($csn)
{
    global $xoopsDB;
    $csn            = (int) $csn;
    $categoryHelper = new CategoryHelper('tad_gphotos_cate', 'csn', 'of_csn', 'title');
    $album          = $categoryHelper->getCategoryCount('tad_gphotos');
    if (!empty($album[$csn])) {
        redirect_header($_SERVER['PHP_SELF'], 3, sprintf(_MA_TADGPHOTOS_HAVE_ALBUM, $album[$csn]));
        exit;
    }

    $sub_cate = $categoryHelper->getSubCategories($csn);
    if (!empty($sub_cate)) {
        redirect_header($_SERVER['PHP_SELF'], 3, sprintf(_MA_TADGPHOTOS_HAVE_SUB_CATE, count($sub_cate)));
        exit;
    }

    $sql = 'DELETE FROM `' . $xoopsDB->prefix('tad_gphotos_cate') . '` WHERE `csn`=?';
    Utility::query($sql, 'i', [$csn]) or Utility::web_error($sql, __FILE__, __LINE__);
}

//分類底下的相片數
function tad_gphotos_images_num($album_sn)
{
    global $xoopsDB;
    $sql    = 'SELECT COUNT(*) FROM `' . $xoopsDB->prefix('tad_gphotos_images') . '` WHERE `album_sn` = ?';
    $result = Utility::query($sql, 'i', [$album_sn]) or Utility::web_error($sql, __FILE__, __LINE__);

    list($count) = $xoopsDB->fetchRow($result);

    return $count;
}
