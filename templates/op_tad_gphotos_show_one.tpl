<{$breadcrumb|default:''}>
<{if $can_manage_album|default:false}>
    <{$delete_tad_gphotos_func|default:''}>
<{/if}>
<h2>
    <{if $album_name|default:false}>
        <{if $album_url|default:false}>
            <a href="<{$album_url}>" target="_blank" rel="noopener noreferrer"><{$album_name}><span class="visually-hidden">（<{$smarty.const._MD_TADGPHOTOS_NEW_WINDOW}>）</span></a>
        <{else}>
            <{$album_name}>
        <{/if}>
    <{/if}>
    <small class="tad-gphotos-subtext"><{$image_total_text|default:''}></small>
</h2>
<div class="mb-3 d-flex flex-wrap gap-2 align-items-center">
    <{if $tad_gphotos_adm|default:false or $create_album|default:false}>
        <{if $can_manage_album|default:false}>
            <button type="button" onclick="delete_tad_gphotos_func(<{$album_sn|default:0}>);" class="btn btn-danger" aria-label="<{$smarty.const._TAD_DEL}>「<{$album_name|default:''}>」"><i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}></button>
            <a href="<{$xoops_url}>/modules/tad_gphotos/index.php?op=tad_gphotos_form&amp;album_sn=<{$album_sn|default:0}>" class="btn btn-warning"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}></a>
            <form action="<{$action|default:'index.php'}>" method="post" class="d-inline">
                <{$token_form|default:''}>
                <input type="hidden" name="op" value="re_get_tad_gphotos">
                <input type="hidden" name="album_sn" value="<{$album_sn|default:0}>">
                <button type="submit" class="btn btn-info"><i class="fa fa-refresh" aria-hidden="true"></i> <{$smarty.const._MD_TADGPHOTOS_RE_GET}></button>
            </form>
        <{/if}>
        <a href="<{$xoops_url}>/modules/tad_gphotos/index.php?op=tad_gphotos_form&amp;csn=<{$csn|default:0}>" class="btn btn-primary"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MD_TADGPHOTOS_ADD}></a>
    <{/if}>
</div>
<div class="clearfix"></div>

<{include file="$xoops_rootpath/modules/$xoops_dirname/templates/op_tad_gphotos_images_list.tpl"}>
