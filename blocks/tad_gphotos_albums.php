<?php
defined('XOOPS_ROOT_PATH') || exit('Restricted access');

use XoopsModules\Tadtools\Utility;
if (file_exists(dirname(__DIR__) . '/preloads/autoloader.php')) {
    require_once dirname(__DIR__) . '/preloads/autoloader.php';
}
if (!class_exists('XoopsModules\Tadtools\Utility')) {
    require XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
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

//區塊主函式 (tad_gphotos_albums)
function tad_gphotos_albums($options)
{
    global $xoopsDB, $xoTheme;
    $mod_css_ver = @filemtime(XOOPS_ROOT_PATH . '/modules/tad_gphotos/css/module.css') ?: 1;
    if ($xoTheme) {
        $xoTheme->addStylesheet('modules/tad_gphotos/css/module.css?v=' . $mod_css_ver);
    } else {
        $block['css'] = '<link rel="stylesheet" href="' . XOOPS_URL . '/modules/tad_gphotos/css/module.css?v=' . $mod_css_ver . '" type="text/css">';
    }

    // 排序欄位與方向白名單
    $allowed_order = ['album_sort', 'create_date', 'rand()'];
    $allowed_dir   = ['desc', 'asc', ''];

    //{$options[0]} : 列出幾本項目
    $block['options0'] = !empty($options[0]) ? max(1, (int) $options[0]) : 5;
    //{$options[1]} : 排序依據
    $raw_order         = isset($options[1]) ? (string) $options[1] : 'rand()';
    $block['options1'] = in_array($raw_order, $allowed_order, true) ? $raw_order : 'rand()';
    //{$options[2]} : 排序方式
    $raw_dir           = isset($options[2]) ? strtolower((string) $options[2]) : 'desc';
    $block['options2'] = in_array($raw_dir, $allowed_dir, true) ? $raw_dir : 'desc';
    //{$options[3]} : 呈現模式
    $block['display']  = isset($options[3]) && $options[3] !== '' ? (string) $options[3] : 'cover';
    //{$options[4]} : 縮圖寬度
    $block['width']    = !empty($options[4]) ? (int) $options[4] : 150;
    //{$options[5]} : 縮圖高度
    $block['height']   = !empty($options[5]) ? (int) $options[5] : 150;

    $block['img_height'] = $block['height'] - 30;
    $block['content']    = [];

    $order_sql = $block['options1'] === 'rand()' ? 'RAND()' : "`{$block['options1']}` " . strtoupper($block['options2']);
    $sql       = 'SELECT * FROM `' . $xoopsDB->prefix('tad_gphotos') . '` ORDER BY ' . $order_sql . ' LIMIT 0,?';
    $result    = Utility::query($sql, 'i', [$block['options0']]) or Utility::web_error($sql, __FILE__, __LINE__);

    $albums    = [];
    $album_sns = [];
    while ($all = $xoopsDB->fetchArray($result)) {
        $all['cover'] = [];
        $albums[]     = $all;
        $album_sns[]  = (int) $all['album_sn'];
    }

    // 批次查詢封面以減少 N+1 查詢
    if (!empty($album_sns)) {
        $in_sql  = implode(',', array_unique($album_sns));
        $sql2    = 'SELECT `album_sn`, `image_sn`, `image_url`, `image_description` FROM `' . $xoopsDB->prefix('tad_gphotos_images') . "` WHERE `album_sn` IN ({$in_sql})";
        $result2 = $xoopsDB->query($sql2);
        $by_alb  = [];
        if ($result2) {
            while ($img = $xoopsDB->fetchArray($result2)) {
                $by_alb[(int) $img['album_sn']][] = $img;
            }
        }
        foreach ($albums as $idx => $alb) {
            $asn = (int) $alb['album_sn'];
            if (!empty($by_alb[$asn])) {
                $albums[$idx]['cover'] = $by_alb[$asn][array_rand($by_alb[$asn])];
            }
        }
    }

    $block['content'] = $albums;
    return $block;
}

//區塊編輯函式 (tad_gphotos_albums_edit)
function tad_gphotos_albums_edit($options)
{

    //{$options[0]} : 列出幾本項目
    $opt0 = !empty($options[0]) ? (int) $options[0] : 5;
    $opt1 = $options[1] ?? 'album_sort';
    $opt2 = $options[2] ?? '';
    $opt3 = $options[3] ?? 'cover';
    //{$options[4]} : 縮圖寬度
    $opt4 = !empty($options[4]) ? (int) $options[4] : 150;
    //{$options[5]} : 縮圖高度
    $opt5 = !empty($options[5]) ? (int) $options[5] : 150;

    //"排序依據"預設值
    $selected_1_0 = ($opt1 == 'album_sort') ? 'selected' : '';
    $selected_1_1 = ($opt1 == 'create_date') ? 'selected' : '';
    $selected_1_2 = ($opt1 == 'rand()') ? 'selected' : '';

    //"排序方式"預設值
    $selected_2_0 = ($opt2 == 'desc') ? 'selected' : '';
    $selected_2_1 = ($opt2 == '') ? 'selected' : '';

    //"呈現模式"預設值
    $selected_3_0 = ($opt3 == 'cover') ? 'selected' : '';
    $selected_3_1 = ($opt3 == 'text') ? 'selected' : '';

    $form = "
    <ol class='my-form'>
        <!--列出幾本項目-->
        <li class='my-row'>
            <label class='my-label' for='tg_albums_opt0'>" . _MB_TAD_GPHOTOS_ALBUMS_OPT0 . "</label>
            <div class='my-content'>
                <input type='text' id='tg_albums_opt0' class='my-input' name='options[0]' value='{$opt0}' size='6'>
            </div>
        </li>
        <!--排序依據-->
        <li class='my-row'>
            <label class='my-label' for='tg_albums_opt1'>" . _MB_TAD_GPHOTOS_ORDER_BY . "</label>
            <div class='my-content'>
                <select id='tg_albums_opt1' name='options[1]' class='my-input'>
                    <option value='album_sort' $selected_1_0>" . _MB_TAD_GPHOTOS_ORDER_SORT . "</option>
                    <option value='create_date' $selected_1_1>" . _MB_TAD_GPHOTOS_ORDER_DATE . "</option>
                    <option value='rand()' $selected_1_2>" . _MB_TAD_GPHOTOS_ORDER_RAND . "</option>
                </select>
            </div>
        </li>
        <!--排序方式-->
        <li class='my-row'>
            <label class='my-label' for='tg_albums_opt2'>" . _MB_TAD_GPHOTOS_SORT_TYPE . "</label>
            <div class='my-content'>
                <select id='tg_albums_opt2' name='options[2]' class='my-input'>
                    <option value='desc' $selected_2_0>" . _MB_TAD_GPHOTOS_SORT_DESC . "</option>
                    <option value='' $selected_2_1>" . _MB_TAD_GPHOTOS_SORT_ASC . "</option>
                </select>
            </div>
        </li>
        <!--呈現模式-->
        <li class='my-row'>
            <label class='my-label' for='tg_albums_opt3'>" . _MB_TAD_GPHOTOS_ALBUMS_OPT3 . "</label>
            <div class='my-content'>
                <select id='tg_albums_opt3' name='options[3]' class='my-input'>
                    <option value='cover' $selected_3_0>" . _MB_TAD_GPHOTOS_ALBUMS_OPT3_VAL0 . "</option>
                    <option value='text' $selected_3_1>" . _MB_TAD_GPHOTOS_ALBUMS_OPT3_VAL1 . "</option>
                </select>
            </div>
        </li>
        <!--縮圖寬度-->
        <li class='my-row'>
            <label class='my-label' for='tg_albums_opt4'>" . _MB_TAD_GPHOTOS_THUMBS_OWIDTH . "</label>
            <div class='my-content'>
                <input type='text' id='tg_albums_opt4' name='options[4]' value='{$opt4}' class='my-input'>
            </div>
        </li>
        <!--縮圖高度-->
        <li class='my-row'>
            <label class='my-label' for='tg_albums_opt5'>" . _MB_TAD_GPHOTOS_THUMBS_OHEIGHT . "</label>
            <div class='my-content'>
                <input type='text' id='tg_albums_opt5' name='options[5]' value='{$opt5}' class='my-input'>
            </div>
        </li>
    </ol>
    ";
    return $form;
}
