<?php
defined('XOOPS_ROOT_PATH') || exit('Restricted access');

use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_gphotos\Tools;
if (!class_exists('XoopsModules\Tadtools\Utility')) {
    require XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}
if (!class_exists('XoopsModules\Tad_gphotos\Tools')) {
    require dirname(__DIR__) . '/preloads/autoloader.php';
}

/**
 * Tad Gphotos module
 *
 * You may not change or alter any portion of this comment or credits
 * of supporting developers from this source code or any supporting source code
 * which is considered copyrighted (c) material of the original comment or credit authors.
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 *
 * @copyright  The XOOPS Project http://sourceforge.net/projects/xoops/
 * @license    http://www.fsf.org/copyleft/gpl.html GNU public license
 * @package    Tad Gphotos
 * @since      2.5
 * @author     tad
 * @version    $Id $
 **/

//區塊主函式 (tad_gphotos_thumbs)
function tad_gphotos_thumbs($options)
{
    global $xoopsDB, $xoTheme;
    $mod_css_ver = @filemtime(XOOPS_ROOT_PATH . '/modules/tad_gphotos/css/module.css') ?: 1;
    if ($xoTheme) {
        $xoTheme->addStylesheet('modules/tad_gphotos/css/module.css?v=' . $mod_css_ver);
    } else {
        $block['css'] = '<link rel="stylesheet" href="' . XOOPS_URL . '/modules/tad_gphotos/css/module.css?v=' . $mod_css_ver . '" type="text/css">';
    }
    // 排序欄位與方向白名單
    $allowed_order = ['image_sn', 'rand()'];
    $allowed_dir   = ['desc', 'asc', ''];

    //{$options[0]} : 選擇相簿
    $album_sn          = !empty($options[0]) ? (int) $options[0] : 0;
    //{$options[1]} : 相片數
    $block['options1'] = !empty($options[1]) ? max(1, (int) $options[1]) : 20;
    //{$options[2]} : 排序依據
    $raw_order         = !empty($options[2]) ? (string) $options[2] : 'rand()';
    $block['options2'] = in_array($raw_order, $allowed_order, true) ? $raw_order : 'rand()';
    //{$options[3]} : 排序方式
    $raw_dir           = isset($options[3]) ? strtolower((string) $options[3]) : '';
    $block['options3'] = in_array($raw_dir, $allowed_dir, true) ? $raw_dir : '';
    //{$options[4]} : 縮圖寬度
    $block['width']    = !empty($options[4]) ? (int) $options[4] : 150;
    //{$options[5]} : 縮圖高度
    $block['height']   = !empty($options[5]) ? (int) $options[5] : 150;
    $block['content']  = [];

    $params = [];
    $where  = '';

    if (!empty($album_sn)) {
        $where    = 'WHERE `album_sn` = ?';
        $params[] = $album_sn;
    } else {
        $where = 'ORDER BY `create_date` DESC LIMIT 0, 1';
    }

    $sql    = 'SELECT `album_sn`, `album_url`, `album_name` FROM `' . $xoopsDB->prefix('tad_gphotos') . "` $where";
    $result = Utility::query($sql, str_repeat('i', count($params)), $params);
    if (!$result) {
        return $block;
    }

    $row = $xoopsDB->fetchRow($result);
    if (!$row) {
        return $block;
    }
    list($album_sn, $album_url, $album_name) = $row;
    // 正規化網址（移除多帳號登入的 /u/<序號>/ 段），舊資料亦適用
    $album_url                               = Tools::normalize_google_photos_url((string) $album_url);
    $url_parts                               = explode('?key=', $album_url, 2);
    $url                                     = $url_parts[0] ?? '';
    $key                                     = $url_parts[1] ?? '';

    $order_sql = $block['options2'] === 'rand()' ? 'RAND()' : "`{$block['options2']}` " . strtoupper($block['options3']);
    $sql       = 'SELECT * FROM `' . $xoopsDB->prefix('tad_gphotos_images') . '` WHERE `album_sn` = ? ORDER BY ' . $order_sql . ' LIMIT 0, ?';
    $result    = Utility::query($sql, 'ii', [(int) $album_sn, (int) $block['options1']]) or Utility::web_error($sql, __FILE__, __LINE__);

    $content = [];
    while ($all = $xoopsDB->fetchArray($result)) {
        $all['image_link'] = ($url !== '' && $key !== '') ? "{$url}/photo/{$all['image_id']}?key={$key}" : $all['image_url'];
        $content[]         = $all;
    }
    $block['content']    = $content;
    $block['album_sn']   = (int) $album_sn;
    $block['album_name'] = (string) $album_name;
    $block['album_url']  = (string) $album_url;
    return $block;
}

//區塊編輯函式 (tad_gphotos_thumbs_edit)
function tad_gphotos_thumbs_edit($options)
{
    global $xoopsDB;

    $opt0 = $options[0] ?? '';
    //{$options[1]} : 相片數
    $opt1 = !empty($options[1]) ? (int) $options[1] : 20;
    $opt2 = $options[2] ?? 'image_sn';
    $opt3 = $options[3] ?? '';
    //{$options[4]} : 縮圖寬度
    $opt4 = !empty($options[4]) ? (int) $options[4] : 150;
    //{$options[5]} : 縮圖高度
    $opt5 = !empty($options[5]) ? (int) $options[5] : 150;

    //"排序依據"預設值
    $selected_2_0 = ($opt2 == 'image_sn') ? 'selected' : '';
    $selected_2_1 = ($opt2 == 'rand()') ? 'selected' : '';

    //"排序方式"預設值
    $selected_3_0 = ($opt3 == 'desc') ? 'selected' : '';
    $selected_3_1 = ($opt3 == '') ? 'selected' : '';

    //"選擇相簿"預設值
    $sql    = 'SELECT `album_sn`, `album_name` FROM `' . $xoopsDB->prefix('tad_gphotos') . '` ORDER BY `create_date` DESC';
    $result = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

    $opt = '<option value="">' . _MB_TAD_GPHOTOS_LATEST_ALBUM . '</option>';
    while ($album = $xoopsDB->fetchArray($result)) {
        $selected  = ($opt0 == $album['album_sn']) ? 'selected' : '';
        $safe_name = htmlspecialchars((string) $album['album_name'], ENT_QUOTES, 'UTF-8');
        $opt .= "<option value='{$album['album_sn']}' $selected>{$safe_name}</option>";
    }

    $form = "
    <ol class='my-form'>
        <!--選擇相簿-->
        <li class='my-row'>
            <label class='my-label' for='tg_thumbs_opt0'>" . _MB_TAD_GPHOTOS_CHOOSE_ALBUM . "</label>
            <div class='my-content'>
                <select id='tg_thumbs_opt0' name='options[0]' class='my-input'>
                    {$opt}
                </select>
            </div>
        </li>
        <!--相片數-->
        <li class='my-row'>
            <label class='my-label' for='tg_thumbs_opt1'>" . _MB_TAD_GPHOTOS_THUMBS_NUM . "</label>
            <div class='my-content'>
                <input type='text' id='tg_thumbs_opt1' name='options[1]' value='{$opt1}' class='my-input'>
            </div>
        </li>
        <!--排序依據-->
        <li class='my-row'>
            <label class='my-label' for='tg_thumbs_opt2'>" . _MB_TAD_GPHOTOS_ORDER_BY . "</label>
            <div class='my-content'>
                <select id='tg_thumbs_opt2' name='options[2]' class='my-input'>
                    <option value='image_sn' $selected_2_0>" . _MB_TAD_GPHOTOS_ORDER_SN . "</option>
                    <option value='rand()' $selected_2_1>" . _MB_TAD_GPHOTOS_ORDER_RAND . "</option>
                </select>
            </div>
        </li>
        <!--排序方式-->
        <li class='my-row'>
            <label class='my-label' for='tg_thumbs_opt3'>" . _MB_TAD_GPHOTOS_SORT_TYPE . "</label>
            <div class='my-content'>
                <select id='tg_thumbs_opt3' name='options[3]' class='my-input'>
                    <option value='desc' $selected_3_0>" . _MB_TAD_GPHOTOS_SORT_DESC . "</option>
                    <option value='' $selected_3_1>" . _MB_TAD_GPHOTOS_SORT_ASC . "</option>
                </select>
            </div>
        </li>
        <!--縮圖寬度-->
        <li class='my-row'>
            <label class='my-label' for='tg_thumbs_opt4'>" . _MB_TAD_GPHOTOS_THUMBS_OWIDTH . "</label>
            <div class='my-content'>
                <input type='text' id='tg_thumbs_opt4' name='options[4]' value='{$opt4}' class='my-input'>
            </div>
        </li>
        <!--縮圖高度-->
        <li class='my-row'>
            <label class='my-label' for='tg_thumbs_opt5'>" . _MB_TAD_GPHOTOS_THUMBS_OHEIGHT . "</label>
            <div class='my-content'>
                <input type='text' id='tg_thumbs_opt5' name='options[5]' value='{$opt5}' class='my-input'>
            </div>
        </li>
    </ol>
    ";
    return $form;
}
