<?php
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

xoops_loadLanguage('main', 'tadtools');
define('_MA_TADGPHOTOS_ALBUM_ID', 'Album ID');
define('_MA_TADGPHOTOS_ALBUM_URL', 'Photo Album URL');
define('_MA_TADGPHOTOS_UID', 'Publisher');
define('_MA_TADGPHOTOS_CREATE_DATE', 'Create Date');
define('_MA_TADGPHOTOS_SHOW_ALBUM_SN_FILES', '');
define('_MD_TADGPHOTOS_ALBUM_NAME', 'Album Name');
define('_MD_TADGPHOTOS_ALBUM_NAME_HELP', '(Do not fill, will automatically crawl)');
define('_MD_TADGPHOTOS_ALBUM_URL', 'Photo Album URL');
define('_MD_TADGPHOTOS_ALBUM_URL_DEMO', 'https://photos.google.com/share/xxxx?key=xxxx');
define('_MD_TADGPHOTOS_ALBUM_URL_HEPL', '<ol><li>Please connect to <a href="https://photos.google.com/albums" target="_blank" rel="noopener noreferrer">Google Photos (opens in new window)</a></li><li>If there is no album in it, please click "+Create" above and select "Shared Album" to create it.</li><li>If there is already an album, but not "Shared Album", please enter the album first and click the icon in the upper right corner: <br><img src="images/setup0.png" alt="Click the menu icon in the upper right corner" class="img-fluid" style="margin-bottom:10px;"></li><li>Click "Options", then turn on sharing:<br><img src="images/setup.png" alt="Enable album sharing options" class="img-fluid" style="margin-bottom:10px;"></li><li>At this point, the URL should be in the format <strong style="background: #fcffe5;padding:4px 8px;border:1px solid #595959;">https://photos.google.com/<span style="color:#a80000;">share</span>/album-ID<span style="color:#a80000;">?key=</span>album-key</strong></li><li>Up to 300 photos at a time, so if there are more than 300 photos in the album, split them into a second album.</li></ol>');
define('_MD_TADGPHOTOS_UID', 'Publisher');
define('_MD_TADGPHOTOS_CREATE_DATE', 'Create Date');
define('_MD_TADGPHOTOS_ALBUM_SN', 'Photo Album Number');
define('_MD_TADGPHOTOS_ALBUM_ID', 'Album ID');
define('_MD_TADGPHOTOS_IMAGE_SN', 'Running Number');
define('_MD_TADGPHOTOS_IMAGE_ID', 'Photo ID');
define('_MD_TADGPHOTOS_IMAGE_WIDTH', 'Photo Width');
define('_MD_TADGPHOTOS_IMAGE_HEIGHT', 'Photo Height');
define('_MD_TADGPHOTOS_IMAGE_URL', 'Photo URL');
define('_MD_TADGPHOTOS_IMAGE_DESCRIPTION', 'Photo description');
define('_MA_TADGPHOTOS_ALBUM_SN', 'Photo Album Number');
define('_MA_TADGPHOTOS_IMAGE_ID', 'Photo ID');
define('_MA_TADGPHOTOS_IMAGE_WIDTH', 'Photo Width');
define('_MA_TADGPHOTOS_IMAGE_HEIGHT', 'Photo Height');
define('_MA_TADGPHOTOS_IMAGE_URL', 'Photo URL');
define('_MA_TADGPHOTOS_IMAGE_DESCRIPTION', 'Photo description');
define('_MA_TADGPHOTOS_IMAGE_TOTAL', '(Total %s photos)');
define('_MD_TADGPHOTOS_ADD', 'Add Google Album');
define('_MD_TADGPHOTOS_RE_GET', 're-capture photo');
define('_MD_TADGPHOTOS_CSN', 'Category');
define('_MD_TADGPHOTOS_CATE_COUNT', 'There are %s of photo albums');
define('_MD_TADGPHOTOS_UNCATEGORIZED', 'uncategorized');
define('_MD_TADGPHOTOS_NUMBER_OF_PHOTOS', 'Number of photos');
define('_MD_TADGPHOTOS_HOME', 'Album list');
define('_MD_TADGPHOTOS_NO_ALBUM_YET', 'No photo album yet');
define('_MD_TADGPHOTOS_ADD_CATE', 'Creation of new categories');
define('_MD_TADGPHOTOS_CATE_FORM', 'Editing Categories');
define('_MD_TADGPHOTOS_CATE_TITLE', 'Classification Title');
define('_MD_TADGPHOTOS_OF_CSN', 'category');
define('_MD_TADGPHOTOS_CATE_DESCRIPTION', 'Category Description');

define('_MD_TADGPHOTOS_URL_ALERT', 'Please do not use "https://photos.app.goo.gl" to share the website. \nPlease use the URL listed on your browser, which should start with "https://photos.google.com/share".');

define('_MD_TADGPHOTOS_SORT', 'Album sorting method');
define('_MD_TADGPHOTOS_SORT_BY_TITLE', 'sort by album name');
define('_MD_TADGPHOTOS_SORT_BY_CUSTOM', 'Sort by manual drag and drop');
define('_MD_TADGPHOTOS_NEW_WINDOW', 'opens in new window');
define('_MD_TADGPHOTOS_INVALID_URL', 'Invalid album URL. Please use a full public https://photos.google.com/share/ URL.');
define('_MD_TADGPHOTOS_CRAWL_FAIL', 'Unable to fetch the Google Photos album. Please verify the URL is public and accessible.');
define('_MD_TADGPHOTOS_ALBUM_NOT_FOUND', 'The specified album was not found.');
define('_MD_TADGPHOTOS_PHOTO_OF', 'Photo of %s');
