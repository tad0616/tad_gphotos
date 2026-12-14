
<{if $csn|default:0 and $cate|default:false}>
    <div class="row">
        <div class="col-sm-4">
            <h3>
                <{$cate.title|default:''|escape}>
            </h3>
        </div>
        <div class="col-sm-8 text-end">
            <div style="margin-top: 10px;">
                <{if $now_op|default:''!="tad_gphotos_add_cate_form" and $csn|default:0}>
                    <span <{if $cate.cannot_del|default:false}>data-bs-toggle="tooltip" data-bs-placement="top" title="<{$cate.cannot_del_tip|default:''|escape}>"<{/if}>>
                        <button type="button" onclick="delete_tad_gphotos_cate_func(<{$cate.csn|default:0}>);" class="btn btn-sm btn-danger" <{if $cate.cannot_del|default:false}>disabled<{/if}> aria-label="<{$smarty.const._TAD_DEL}>「<{$cate.title|default:''|escape}>」"><i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}></button>
                    </span>
                    <a href="main.php?op=tad_gphotos_add_cate_form&amp;csn=<{$csn|default:0}>" class="btn btn-sm btn-warning"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._MD_TADGPHOTOS_CATE_FORM}></a>
                <{/if}>
            </div>
        </div>
    </div>

    <{if $cate.description|default:false}>
        <div class="row">
            <div class="col-sm-12">
                <div class="alert alert-success"><{$cate.description}></div>
            </div>
        </div>
    <{/if}>
<{/if}>

<h3><{$smarty.const._MD_TADGPHOTOS_CATE_FORM}></h3>

<form action="<{$smarty.server.PHP_SELF|escape}>" method="post" id="myForm" enctype="multipart/form-data">
    <div class="row">
        <div class="col-sm-6">
            <div class="row mb-3">
                <label for="title" class="col-form-label">
                    <{$smarty.const._MD_TADGPHOTOS_CATE_TITLE}>
                </label>
                <div>
                    <input type="text" name="title" value="<{$title|default:''|escape}>" id="title" class="validate[required] form-control" required>
                </div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="row mb-3">
                <label for="of_csn" class="col-form-label">
                    <{$smarty.const._MD_TADGPHOTOS_OF_CSN}>
                </label>
                <div>
                    <select name="of_csn" id="of_csn" class="form-select">
                        <option value="">/</option>
                        <{$cate_options|default:''}>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-3">
        <label for="description" class="col-form-label">
            <{$smarty.const._MD_TADGPHOTOS_CATE_DESCRIPTION}>
        </label>
        <div>
            <{$editor|default:''}>
        </div>
    </div>

    <fieldset class="row mb-3">
        <legend class="col-form-label fs-6">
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