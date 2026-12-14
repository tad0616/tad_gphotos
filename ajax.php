<?php
use Xmf\Request;
use XoopsModules\Tadtools\AccessibilityFixer;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_gphotos\Tools;
/*-----------引入檔案區--------------*/
require_once __DIR__ . '/header.php';
// 關閉除錯訊息
$xoopsLogger->activated = false;

// 僅允許 POST 且驗證權限與 XOOPS Token（不銷毀 Token 以支援同頁多次操作）
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit(_TAD_PERMISSION_DENIED);
}
if (!Tools::chk_permission('return')) {
    http_response_code(403);
    exit(_TAD_PERMISSION_DENIED);
}
if (!$GLOBALS['xoopsSecurity']->check(false)) {
    http_response_code(403);
    exit(_TAD_PERMISSION_DENIED);
}

/*-----------執行動作判斷區----------*/
$op           = Request::getString('op', '', 'POST');
$value        = Request::getString('value', '', 'POST');
$image_sn     = Request::getInt('image_sn', 0, 'POST');
$album_sn_arr = Request::getArray('album_sn', [], 'POST');

switch ($op) {
    case 'save_title':
        $value = update_tad_gphotos_images($image_sn, 'image_description', $value);
        die(htmlspecialchars($value, ENT_QUOTES, 'UTF-8'));

    case 'save_sort':
        $value = save_sort($album_sn_arr);
        die($value);
}

/*-----------功能函數區--------------*/

//更新tad_gphotos_images某一筆資料
function update_tad_gphotos_images($image_sn, $col, $value)
{
    global $xoopsDB;

    $allowed_cols = ['image_description'];
    if (!in_array($col, $allowed_cols, true)) {
        http_response_code(400);
        exit(_TAD_PERMISSION_DENIED);
    }

    $image_sn = (int) $image_sn;
    // 驗證該相片所屬相簿是否為管理員或擁有者
    $sql    = 'SELECT a.`uid` FROM `' . $xoopsDB->prefix('tad_gphotos') . '` AS a
               JOIN `' . $xoopsDB->prefix('tad_gphotos_images') . '` AS i ON a.`album_sn` = i.`album_sn`
               WHERE i.`image_sn` = ?';
    $result = Utility::query($sql, 'i', [$image_sn]);
    $row    = $result ? $xoopsDB->fetchArray($result) : false;
    if (!$row || !Tools::can_manage_album($row['uid'], 'return')) {
        http_response_code(403);
        exit(_TAD_PERMISSION_DENIED);
    }

    $clean_value = AccessibilityFixer::of((string) $value);
    $sql         = 'UPDATE `' . $xoopsDB->prefix('tad_gphotos_images') . '` SET `' . $col . '` = ? WHERE `image_sn` = ?';
    Utility::query($sql, 'si', [$clean_value, $image_sn]) or exit(_TAD_SORT_FAIL);

    return $clean_value;
}

function save_sort($album_sn_arr = [])
{
    global $xoopsDB;
    $sort = 1;
    foreach ($album_sn_arr as $album_sn) {
        $album_sn = (int) $album_sn;
        $sql      = 'UPDATE `' . $xoopsDB->prefix('tad_gphotos') . '` SET `album_sort`=? WHERE `album_sn`=?';
        Utility::query($sql, 'ii', [$sort, $album_sn]) or exit(_TAD_SORT_FAIL . ' (' . date('Y-m-d H:i:s') . ')');

        $sort++;
    }
    return _TAD_SORTED . ' (' . date('Y-m-d H:i:s') . ')';
}
