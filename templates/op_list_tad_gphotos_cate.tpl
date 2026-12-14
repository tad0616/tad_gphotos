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
                <a href="<{$xoops_url}>/modules/tad_gphotos/index.php?op=tad_gphotos_form&amp;csn=<{$csn|default:0}>" class="btn btn-outline-dark">
                    <i class="fa fa-images" aria-hidden="true"></i> <{$smarty.const._MA_TADGPHOTOS_ADD_GPHOTO}>
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-9 col-md-8">
        <div class="mod-header">
            <h2 class="mod-header-title">
                <{if $cate|default:false}>
                    <{$cate.title|default:''|escape}>
                <{else}>
                    <{$smarty.const._MA_TADGPHOTOS_TITLE}>
                <{/if}>
                <span class="mod-count-badge"><{$smarty.const._MA_TADGPHOTOS_COUNT}><{$smarty.const._TAD_FOR}><{$gphotos_count|default:0}></span>
            </h2>
            <{if $cate|default:false and $now_op|default:''!="tad_gphotos_add_cate_form" and $csn|default:0}>
                <div class="mod-actions">
                    <a href="main.php?op=tad_gphotos_add_cate_form&amp;csn=<{$csn|default:0}>" class="btn btn-sm btn-warning">
                        <i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}>
                    </a>
                    <span class="d-inline-block" <{if $cate.cannot_del|default:false}>data-bs-toggle="tooltip" data-bs-placement="top" title="<{$cate.cannot_del_tip|default:''|escape}>"<{/if}>>
                        <button type="button" onclick="delete_tad_gphotos_cate_func(<{$cate.csn|default:0}>);" class="btn btn-sm btn-danger" <{if $cate.cannot_del|default:false}>disabled aria-describedby="cate_del_reason"<{/if}> aria-label="<{$smarty.const._TAD_DEL}>「<{$cate.title|default:''|escape}>」">
                            <i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}>
                        </button>
                    </span>
                </div>
            <{/if}>
        </div>

        <{if $cate|default:false and $cate.cannot_del|default:false}>
            <p id="cate_del_reason" class="mod-warn-note">
                <i class="fa fa-circle-info" aria-hidden="true"></i> <{$cate.cannot_del_tip|default:''|escape}>
            </p>
        <{/if}>

        <{if $cate|default:false and $cate.description|default:false}>
            <div class="mod-desc-panel"><{$cate.description}></div>
        <{/if}>

        <{if $gphotos|default:false}>
            <div id="album_sort_msg" class="mod-status-msg" role="status" aria-live="polite"></div>
            <table
                class="table table-hover"
                data-toggle="table"
                data-pagination="true"
                data-page-size="20"
                data-page-list="[10, 20, 50, 100, All]"
                data-search="true"
                data-mobile-responsive="true"
                data-sticky-header="true"
            >
                <caption class="visually-hidden"><{$smarty.const._MA_TADGPHOTOS_TITLE}></caption>
                <thead>
                    <tr>
                        <th scope="col" data-sortable="true"><{$smarty.const._MA_TADGPHOTOS_TITLE}></th>
                        <th scope="col" data-sortable="true" class="c"><{$smarty.const._MD_TADGPHOTOS_NUMBER_OF_PHOTOS}></th>
                        <th scope="col" data-sortable="true" class="c"><{$smarty.const._MD_TADGPHOTOS_CREATE_DATE}></th>
                        <th scope="col" data-sortable="false" class="c"><{$smarty.const._TAD_FUNCTION}></th>
                    </tr>
                </thead>
                <tbody id="sort">
                    <{foreach from=$gphotos item=album}>
                        <tr id="album_sn_<{$album.album_sn}>">
                            <td class="m">
                                <a class="mod-album-link" href="<{$xoops_url}>/modules/tad_gphotos/index.php?album_sn=<{$album.album_sn}>"><{$album.album_name|escape}></a>
                            </td>
                            <td class="c"><{$album.photo_num}></td>
                            <td class="c"><{$album.create_date}></td>
                            <td class="c">
                                <div class="d-inline-flex flex-wrap gap-2 justify-content-center">
                                    <a href="<{$xoops_url}>/modules/tad_gphotos/index.php?op=tad_gphotos_form&amp;album_sn=<{$album.album_sn}>" class="btn btn-sm btn-info" id="update<{$album.album_sn}>" aria-label="<{$smarty.const._TAD_EDIT}>「<{$album.album_name|escape}>」">
                                        <i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}>
                                    </a>
                                    <button type="button" onclick="delete_tad_gphotos_func(<{$album.album_sn}>);" class="btn btn-sm btn-danger" id="del<{$album.album_sn}>" aria-label="<{$smarty.const._TAD_DEL}>「<{$album.album_name|escape}>」">
                                        <i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <{/foreach}>
                </tbody>
            </table>
            <script type="text/javascript">
                $(document).ready(function(){
                    $('#sort').sortable({ opacity: 0.6, cursor: 'move', update: function() {
                        var order = $(this).sortable('serialize') + '&op=save_sort&XOOPS_TOKEN_REQUEST=<{$ajax_token|default:""|escape:"url"}>';
                        $.post('../ajax.php', order, function(theResponse){
                            $('#album_sort_msg').text(theResponse);
                        });
                    }
                    });
                });
            </script>
        <{else}>
            <div class="mod-empty-state">
                <p class="h5 mb-3"><{$smarty.const._MA_TADGPHOTOS_NO_GPHOTOS}></p>
                <a href="<{$xoops_url}>/modules/tad_gphotos/index.php?op=tad_gphotos_form&amp;csn=<{$csn|default:0}>" class="btn btn-primary">
                    <i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MA_TADGPHOTOS_ADD_GPHOTO}>
                </a>
            </div>
        <{/if}>
    </div>
</div>