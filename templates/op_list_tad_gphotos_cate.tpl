<div id="save_msg" role="status" aria-live="polite"></div>
<div class="row">
    <div class="col-sm-3">
        <{$ztree_code|default:''}>

        <{if $cate|default:false}>
            <div>
                <h3><{$cate.title|default:''|escape}></h3>
                <ul>
                    <li style="line-height:2;"><{$smarty.const._MA_TADGPHOTOS_COUNT}><{$smarty.const._TAD_FOR}><{$total|default:0}></li>
                </ul>
            </div>
        <{/if}>

        <div class="text-center d-grid gap-2">
            <a href="main.php?op=tad_gphotos_add_cate_form" class="btn btn-info"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MA_TADGPHOTOS_ADD_CATE}></a>
        </div>
    </div>
    <div class="col-sm-9">
        <{if $cate|default:false}>
            <div class="row">
                <div class="col-sm-4">
                    <h3>
                        <{$cate.title|default:''|escape}>
                    </h3>
                </div>
                <div class="col-sm-8 text-end">
                    <div style="margin: 10px 0px;">
                        <{if $now_op|default:''!="tad_gphotos_add_cate_form" and $csn|default:0}>
                            <span <{if $cate.cannot_del|default:false}>data-bs-toggle="tooltip" data-bs-placement="top" title="<{$cate.cannot_del_tip|default:''|escape}>"<{/if}>>
                                <button type="button" onclick="delete_tad_gphotos_cate_func(<{$cate.csn|default:0}>);" class="btn btn-sm btn-danger" <{if $cate.cannot_del|default:false}>disabled<{/if}> aria-label="<{$smarty.const._TAD_DEL}>「<{$cate.title|default:''|escape}>」"><i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}></button>
                            </span>
                            <a href="main.php?op=tad_gphotos_add_cate_form&amp;csn=<{$csn|default:0}>" class="btn btn-sm btn-warning"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}></a>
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

        <{if $gphotos|default:false}>
            <div id="album_sort_msg" role="status" aria-live="polite"></div>
            <form action="main.php" method="post">
                <table class="table table-striped table-bordered">
                    <caption class="visually-hidden"><{$smarty.const._MA_TADGPHOTOS_TITLE}></caption>
                    <thead>
                        <tr>
                            <th scope="col" class="text-nowrap"><{$smarty.const._MA_TADGPHOTOS_TITLE}></th>
                            <th scope="col" class="text-nowrap c"><{$smarty.const._MD_TADGPHOTOS_NUMBER_OF_PHOTOS}></th>
                            <th scope="col" class="text-nowrap c"><{$smarty.const._MD_TADGPHOTOS_CREATE_DATE}></th>
                            <th scope="col" class="text-nowrap c"><{$smarty.const._TAD_FUNCTION}></th>
                        </tr>
                    </thead>
                    <tbody id="sort">
                        <{foreach from=$gphotos item=album}>
                            <tr id="album_sn_<{$album.album_sn}>">
                                <td class="m">
                                    <a href="<{$xoops_url}>/modules/tad_gphotos/index.php?album_sn=<{$album.album_sn}>"><{$album.album_name|escape}></a>
                                </td>
                                <td class="c"><{$album.photo_num}></td>
                                <td class="c"><{$album.create_date}></td>
                                <td class="c">
                                    <button type="button" onclick="delete_tad_gphotos_func(<{$album.album_sn}>);" class="btn btn-sm btn-danger" id="del<{$album.album_sn}>" aria-label="<{$smarty.const._TAD_DEL}>「<{$album.album_name|escape}>」"><i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}></button>
                                    <a href="<{$xoops_url}>/modules/tad_gphotos/index.php?op=tad_gphotos_form&amp;album_sn=<{$album.album_sn}>" class="btn btn-sm btn-info" id="update<{$album.album_sn}>" aria-label="<{$smarty.const._TAD_EDIT}>「<{$album.album_name|escape}>」"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}></a>
                                </td>
                            </tr>
                        <{/foreach}>
                    </tbody>
                </table>
                <{$bar|default:''}>
            </form>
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
            <div class="alert alert-danger text-center">
                <p class="h4 mb-0"><{$smarty.const._MA_TADGPHOTOS_NO_GPHOTOS}></p>
            </div>
        <{/if}>
    </div>
</div>