<?php
use Xmf\Request;
use XoopsModules\Tadtools\Utility;
/*-----------引入檔案區--------------*/
require dirname(dirname(dirname(__DIR__))) . '/include/cp_header.php';
// 關閉除錯訊息
$xoopsLogger->activated = false;
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit(_TAD_PERMISSION_DENIED);
}
$csn  = Request::getInt('csn', 0, 'POST');
$sort = Request::getInt('sort', 0, 'POST');
$sql  = 'UPDATE `' . $xoopsDB->prefix('tad_gphotos_cate') . '` SET `sort`=? WHERE `csn`=?';
Utility::query($sql, 'ii', [$sort, $csn]) or die(_TAD_SORT_FAIL . ' (' . date('Y-m-d H:i:s') . ')');

echo _TAD_SORTED . ' (' . date('Y-m-d H:i:s') . ')';
