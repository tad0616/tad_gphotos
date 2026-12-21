<?php
namespace XoopsModules\Tad_gphotos;

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

use XoopsModules\Tadtools\Utility;

/**
 * Class Tools
 */
class Tools
{
    /**
     * 判斷目前使用者是否為本模組管理員
     */
    public static function is_admin(): bool
    {
        global $xoopsUser, $xoopsModule;
        if (!isset($xoopsUser) || !is_object($xoopsUser)) {
            return false;
        }
        if (isset($xoopsModule) && is_object($xoopsModule) && $xoopsModule->getVar('dirname') === 'tad_gphotos') {
            return (bool) $xoopsUser->isAdmin($xoopsModule->getVar('mid'));
        }
        return (bool) $xoopsUser->isAdmin();
    }

    /**
     * 檢查是否具備「建立相簿」群組權限
     */
    public static function chk_permission($mode = '')
    {
        global $xoopsTpl, $xoopsUser;
        $create_album = Utility::power_chk("tad_gphotos", 1, 0, true, 'tad_gphotos');
        if ($mode == 'return') {
            $uid = ($xoopsUser && is_object($xoopsUser)) ? (int) $xoopsUser->uid() : 0;
            if ($xoopsTpl) {
                $xoopsTpl->assign('now_uid', $uid);
                $xoopsTpl->assign('create_album', $create_album);
            }
            return $create_album;
        }
        if (!$create_album) {
            redirect_header(XOOPS_URL . '/modules/tad_gphotos/index.php', 3, _TAD_PERMISSION_DENIED);
            exit;
        }
        return true;
    }

    /**
     * 判斷目前使用者是否可管理指定相簿（管理員或該相簿擁有者）
     */
    public static function can_manage_album($album_uid, $mode = '')
    {
        global $xoopsUser;
        $allowed = false;
        if (self::is_admin()) {
            $allowed = true;
        } elseif (self::chk_permission('return') && isset($xoopsUser) && is_object($xoopsUser)) {
            $now_uid = (int) $xoopsUser->uid();
            $allowed = ($now_uid > 0 && $now_uid === (int) $album_uid);
        }

        if ($mode === 'return') {
            return $allowed;
        }
        if (!$allowed) {
            redirect_header(XOOPS_URL . '/modules/tad_gphotos/index.php', 3, _TAD_PERMISSION_DENIED);
            exit;
        }
        return true;
    }

    /**
     * 正規化 Google Photos 公開相簿連結
     *
     * 多帳號登入時，Google 會在路徑加上 /u/<帳號序號>/（例如 /u/1/share/...），
     * 此處將其移除，統一成標準的 /share/... 格式；不合法的網址回傳空字串。
     */
    public static function normalize_google_photos_url($url): string
    {
        $url = trim((string) $url);
        if ($url === '' || filter_var($url, FILTER_VALIDATE_URL) === false) {
            return '';
        }
        $parts  = parse_url($url);
        $scheme = strtolower($parts['scheme'] ?? '');
        $host   = strtolower($parts['host'] ?? '');
        $path   = $parts['path'] ?? '';

        if ($scheme !== 'https' || $host !== 'photos.google.com') {
            return '';
        }
        if (preg_match('#^/u/\d+(/share/.+)$#', $path, $matches)) {
            $path = $matches[1];
        }
        if (!str_starts_with($path, '/share/')) {
            return '';
        }

        $normalized = 'https://photos.google.com' . $path;
        if (!empty($parts['query'])) {
            $normalized .= '?' . $parts['query'];
        }
        return $normalized;
    }

    /**
     * 驗證是否為合法的 Google Photos 公開相簿連結（防 SSRF 與 javascript: XSS）
     */
    public static function is_valid_google_photos_url($url): bool
    {
        return self::normalize_google_photos_url($url) !== '';
    }

}
