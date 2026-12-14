
<div class="mod-header">
    <h2 class="mod-header-title">
        <{$smarty.const._MD_TADGPHOTOS_CATE_FORM}>
        <{if $csn|default:0 and $cate|default:false}>
            <span class="mod-count-badge"><{$cate.title|default:''|escape}></span>
        <{/if}>
    </h2>
    <{if $csn|default:0 and $cate|default:false and $now_op|default:''!="tad_gphotos_add_cate_form"}>
        <div class="mod-actions">
            <a href="main.php?op=tad_gphotos_add_cate_form&amp;csn=<{$csn|default:0}>" class="btn btn-sm btn-warning">
                <i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._MD_TADGPHOTOS_CATE_FORM}>
            </a>
            <span class="d-inline-block" <{if $cate.cannot_del|default:false}>data-bs-toggle="tooltip" data-bs-placement="top" title="<{$cate.cannot_del_tip|default:''|escape}>"<{/if}>>
                <button type="button" onclick="delete_tad_gphotos_cate_func(<{$cate.csn|default:0}>);" class="btn btn-sm btn-danger" <{if $cate.cannot_del|default:false}>disabled aria-describedby="cate_form_del_reason"<{/if}> aria-label="<{$smarty.const._TAD_DEL}>「<{$cate.title|default:''|escape}>」">
                    <i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}>
                </button>
            </span>
        </div>
    <{/if}>
</div>

<{if $csn|default:0 and $cate|default:false and $cate.cannot_del|default:false and $now_op|default:''!="tad_gphotos_add_cate_form"}>
    <p id="cate_form_del_reason" class="mod-warn-note">
        <i class="fa fa-circle-info" aria-hidden="true"></i> <{$cate.cannot_del_tip|default:''|escape}>
    </p>
<{/if}>

<div class="mod-panel">
    <form action="<{$smarty.server.PHP_SELF|escape}>" method="post" id="myForm" enctype="multipart/form-data">
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="title" class="form-label fw-semibold">
                    <{$smarty.const._MD_TADGPHOTOS_CATE_TITLE}>
                </label>
                <input type="text" name="title" value="<{$title|default:''|escape}>" id="title" class="validate[required] form-control" required>
            </div>
            <div class="col-md-6">
                <label for="of_csn" class="form-label fw-semibold">
                    <{$smarty.const._MD_TADGPHOTOS_OF_CSN}>
                </label>
                <select name="of_csn" id="of_csn" class="form-select">
                    <option value="">/</option>
                    <{$cate_options|default:''}>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label fw-semibold">
                <{$smarty.const._MD_TADGPHOTOS_CATE_DESCRIPTION}>
            </label>
            <div>
                <{$editor|default:''}>
            </div>
        </div>

        <fieldset class="mb-3">
            <legend class="form-label fw-semibold fs-6">
                <{$smarty.const._MD_TADGPHOTOS_SORT}>
            </legend>
            <div>
                <{$sort_form|default:''}>
            </div>
        </fieldset>

        <div class="bar">
            <{$token_form|default:''}>
            <input type="hidden" name="csn" value="<{$csn|default:0}>">
            <input type="hidden" name="sort" value="<{$sort|default:0}>">
            <input type="hidden" name="op" value="<{$next_op|default:''}>">
            <button type="submit" class="btn btn-primary"><i class="fa fa-floppy-disk" aria-hidden="true"></i> <{$smarty.const._TAD_SAVE}></button>
        </div>
    </form>
</div>