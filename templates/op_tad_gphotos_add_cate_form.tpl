<div id="save_msg" class="mod-status-msg" role="status" aria-live="polite"></div>
<div class="row g-4">
    <div class="col-lg-3 col-md-4">
        <div class="mod-panel">
            <h2 class="mod-panel-title"><{$smarty.const._MA_TADGPHOTOS_CSN_MENU}></h2>
            <{$ztree_code|default:''}>
            <div class="d-grid gap-2 mt-3">
                <a href="main.php?op=tad_gphotos_add_cate_form" class="btn btn-primary">
                    <i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MA_TADGPHOTOS_ADD_CATE}>
                </a>
            </div>
        </div>
    </div>
    <div class="col-lg-9 col-md-8">
        <{include file="$xoops_rootpath/modules/tad_gphotos/templates/op_tad_gphotos_cate_form.tpl"}>
    </div>
</div>