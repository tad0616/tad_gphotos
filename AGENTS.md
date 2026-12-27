# Google 相簿 (tad_gphotos) 開發指引

## 模組概述

- 用途：快速匯入公開的 Google Photos 相簿連結並於網站中展示（不佔本機相片儲存空間），提供相簿分類管理、相片說明即時編輯、拖曳排序、重新擷取相簿，以及相簿列表、無縫跑馬燈與相簿縮圖等區塊。
- 重要入口與目錄：
  - `xoops_version.php`：模組定義（資料表、區塊、模板、偏好設定、安裝／更新／移除鉤子）
  - `index.php`：前台入口（分類與相簿列表、單一相簿檢視、相簿新增／編輯／刪除／重新擷取、前台新增分類）
  - `ajax.php`：前台 AJAX 端點（儲存相片說明 `save_title`、相簿排序 `save_sort`）
  - `function.php`：前後台共用函式（分類樹選項、分類表單與刪除、相簿與相片刪除、相片數統計）
  - `admin/`：後台管理（`main.php` 分類樹與相簿管理、`power.php` 建立相簿權限設定、`save_drag.php`／`save_sort.php` 分類拖曳排序、`menu.php` 後台選單）
  - `class/`：核心類別（`Crawler.php` Google Photos 公開相簿擷取、`Tools.php` 權限檢查、`Update.php` 升級資料庫遷移、`Helper.php`）
  - `blocks/`：三個區塊（`tad_gphotos_albums.php`、`tad_gphotos_marquee.php`、`tad_gphotos_thumbs.php`）
  - `include/`：安裝／更新／移除腳本（`onInstall.php`、`onUpdate.php`、`onUninstall.php`）與搜尋整合（`tad_gphotos_search.php`）
  - `sql/mysql.sql`：資料表結構（`tad_gphotos`、`tad_gphotos_images`、`tad_gphotos_data_center`、`tad_gphotos_cate`）
  - `templates/`、`templates/blocks/`：前後台與區塊 Smarty 樣板
  - `vendor/`：打包的第三方依賴（含 `GuzzleHttp`）
  - `README`：版本更新記錄（無副檔名）

## 上層 XOOPS 開發指引

- 網站層共用規範：`../../CLAUDE.md`（相對於本檔）。已在 context 中就不重讀；否則在修改程式／樣板／資料表或安排測試前先讀。
- 讀不到時明確回報；與本檔規則衝突時先指出，不自行取捨。

## 開工前讀什麼

| 任務主題 | 先讀文件 |
|---|---|
| 模組設定、區塊與資料表結構 | `xoops_version.php`、`sql/mysql.sql` |
| Google Photos 公開相簿擷取與解析 | `class/Crawler.php` |
| 前台相簿操作與 AJAX 端點 | `index.php`、`ajax.php`、`function.php` |
| 後台分類管理與權限檢查 | `admin/main.php`、`admin/power.php`、`class/Tools.php` |
| 資料庫升級與結構遷移 | `include/onUpdate.php`、`class/Update.php` |
| 歷史版本與變更紀錄 | `README` |

## 編碼慣例

- 資料庫操作沿用 `XoopsModules\Tadtools\Utility::query()` 參數化查詢；相簿建立／編輯／排序等權限判斷統一透過 `XoopsModules\Tad_gphotos\Tools::chk_permission()`（對應 `tad_gphotos` 權限編號 `1`）。
- Google Photos 公開相簿擷取集中於 `class/Crawler.php`（透過 `vendor/autoload.php` 載入 `GuzzleHttp\Client` 解析頁面 `AF_initDataCallback` 資料）；外部相簿網址須為完整公開連結，避免短網址造成原圖連結異常。
- **無障礙修正 API**：程式中凡有呼叫 `Wcag::amend()` 者，一律改用 `AccessibilityFixer::of()`；新增程式也不得再使用 `Wcag::amend()`。改寫時一併確認 `use` 匯入與命名空間正確，並核對參數與回傳值的用法與原呼叫相符。

## 邊界

- `vendor/` 為模組打包的第三方依賴，未經明確要求不要手動修改其中檔案。

## 驗證

- 語法檢查：修改 PHP 檔案後，分別使用 `C:\Users\tad\tn\UniServerZ\core\php83\php.exe -l` 與 `C:\Users\tad\tn\UniServerZ\core\php85\php.exe -l` 檢查異動檔案（批次掃描時排除 `vendor/`）。
- 頁面與功能驗證：於本機 `http://localhost/modules/tad_gphotos/` 確認分類與相簿列表、單一相簿相片檢視、相片說明編輯／排序與重新擷取正常運作，並至後台 `admin/main.php` 與 `admin/power.php` 檢查分類管理與權限設定無 PHP 或 Smarty 錯誤。

## 瀏覽網站

需要瀏覽或操作網頁時使用 ego-browser skill。需要登入時記下 TaskSpace ID，呼叫 `handOff()` 後停下（不呼叫 `finish()`），等我回覆「已登入」或「登入完成」再接回同一個 TaskSpace。

## 修補追蹤與交接

若模組根目錄有 `MODULE-CHECK.md`，接手稽核或修補前先讀問題清單與最近一筆紀錄（最新在最上方），再依問題編號核對原始碼及驗證結果。「已修正但未驗證」不等於結案。追蹤檔不是開發指引，也不構成修改授權。
