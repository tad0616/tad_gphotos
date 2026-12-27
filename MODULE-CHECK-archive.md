# XOOPS 模組修補追蹤封存紀錄

### 2026-12-14 15:30｜全模組資安、相容性、無障礙 AAA 與 MySQL 效能檢查及修補

- 新發現：MC-001～MC-014（含高風險 5 項、中風險 7 項、低風險 2 項）。
- 已修正：MC-001～MC-014。異動檔案：`xoops_version.php`、`sql/mysql.sql`、`README`、`class/Tools.php`、`class/Crawler.php`、`class/Helper.php`、`class/Update.php`、`include/onInstall.php`、`include/onUpdate.php`、`include/onUninstall.php`、`function.php`、`index.php`、`ajax.php`、`admin/main.php`、`admin/header.php`、`admin/save_drag.php`、`admin/save_sort.php`、`blocks/tad_gphotos_albums.php`、`blocks/tad_gphotos_marquee.php`、`blocks/tad_gphotos_thumbs.php`、`css/module.css`、`language/tchinese_utf8/main.php`、`language/english/main.php`、`language/tchinese_utf8/blocks.php`、`language/english/blocks.php`、`templates/tad_gphotos_index.tpl`、`templates/tad_gphotos_admin.tpl`、`templates/op_tad_gphotos_list.tpl`、`templates/op_tad_gphotos_show_one.tpl`、`templates/op_tad_gphotos_images_list.tpl`、`templates/op_tad_gphotos_form.tpl`、`templates/op_tad_gphotos_cate_form.tpl`、`templates/op_tad_gphotos_add_cate_form.tpl`、`templates/op_list_tad_gphotos_cate.tpl`、`templates/blocks/tad_gphotos_albums.tpl`、`templates/blocks/tad_gphotos_marquee.tpl`、`templates/blocks/tad_gphotos_thumbs.tpl`。
- 已驗證：
  - PHP 8.3.36 / 8.4.27 / 8.5.12 批次 `php -l` 檢查 36 支 PHP 檔皆 0 錯誤。
  - Smarty 4/5、Bootstrap 5、`Wcag::amend`、除錯碼與 `<lable>` 靜態複掃皆 0 問題。
  - 本機 XOOPS 2.7.4 實測匿名存取 `index.php`（200 無錯）、`GET ajax.php`（405）、匿名 `POST ajax.php`（403）、匿名 `POST insert_tad_gphotos_cate`（遭拒且資料表 0 筆寫入）。
  - 管理員登入實測前台與後台 6 個核心頁面皆回傳 200、無 PHP/Smarty 錯誤且含 XOOPS Token；`GET admin/main.php?op=delete_tad_gphotos_cate` 遭拒。
- 重新開啟：無。
- 未執行的驗證與原因：
  - MC-002（一般會員跨帳號編輯／刪除攔截）：本機資料表目前 0 筆相簿，待建立測試相簿與一般會員帳號實測。
  - MC-004（真實 Google Photos 公開相簿匯入與重新擷取）：需對外連線真實公開相簿 URL。
  - MC-010／MC-012（Bootstrap 5 互動元件與 WCAG 2.1 AAA 鍵盤／對比／跑馬燈實測）：需於瀏覽器實際操作確認。
  - MC-013（索引建立與 `EXPLAIN` 驗證）：未直接對本機資料庫執行 `ALTER TABLE`，待於 XOOPS 後台執行模組更新並匯入測試資料後以 `EXPLAIN` 驗證。
- 建議接手順序：1. 於 XOOPS 後台執行 `tad_gphotos` 模組更新以套用索引（驗證 MC-013）→ 2. 以真實公開相簿連結測試匯入、重新擷取、說明編輯與拖曳排序（驗證 MC-004、MC-010）→ 3. 以一般會員帳號測試水平越權攔截（驗證 MC-002）→ 4. 於瀏覽器進行無障礙鍵盤與對比度實測（驗證 MC-012）。
