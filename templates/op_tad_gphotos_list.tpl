<{$breadcrumb|default:''}>
<h2 class="visually-hidden"><{$smarty.const._MD_TADGPHOTOS_HOME}></h2>

<{if $all_cate|default:false}>
    <div class="mod-grid mb-3">
        <{foreach from=$all_cate item=cate}>
            <div id="csn_<{$cate.csn}>" class="polaroid-cate" style="width: <{$config.polaroid_width}>px; height: <{$config.polaroid_height}>px; margin: <{$config.polaroid_margin_y}>px <{$config.polaroid_margin_x}>px;">
                <a href="index.php?csn=<{$cate.csn}>" class="d-block text-decoration-none">
                    <{if $cate.albums_num==0}>
                        <img src="https://imagefaker.access.mx.com/<{$config.polaroid_width}>x<{$img_height|default:''}>/?retina=1&amp;text=<{$smarty.const._MD_TADGPHOTOS_NO_ALBUM_YET|escape:'url'}>&amp;font=noto" style="width: <{$config.polaroid_width}>px; height: <{$img_height|default:''}>px;" class="thumb-cate-img" alt=""><span class="visually-hidden"><{$cate.title}>（<{$smarty.const._MD_TADGPHOTOS_NO_ALBUM_YET}>）</span>
                    <{elseif $cate.albums_num==1}>
                        <{if $cate.albums.1.image_url|default:false}>
                            <img src="<{$cate.albums.1.image_url|escape}>" class="thumb-cate-img" style="margin:4px; width: <{$config.polaroid_width-8}>px; height: <{$img_height-8}>px;" alt=""><span class="visually-hidden"><{$cate.title}></span>
                        <{/if}>
                    <{elseif $cate.albums_num==2}>
                        <{if $cate.albums.1.image_url|default:false}>
                            <img src="<{$cate.albums.1.image_url|escape}>" class="thumb-cate-img" style="margin:4px 4px 3px 4px; width: <{$config.polaroid_width-8}>px; height: <{$img_height/2-6}>px;" alt="">
                        <{/if}>
                        <{if $cate.albums.2.image_url|default:false}>
                            <img src="<{$cate.albums.2.image_url|escape}>" class="thumb-cate-img" style="margin:0px 4px 3px 4px; width: <{$config.polaroid_width-8}>px; height: <{$img_height/2-6}>px;" alt=""><br>
                        <{/if}>
                        <span class="visually-hidden"><{$cate.title}></span>
                    <{elseif $cate.albums_num==3}>
                        <{if $cate.albums.1.image_url|default:false}>
                            <img src="<{$cate.albums.1.image_url|escape}>" class="thumb-cate-img" style="margin:4px 0px 3px 4px; width: <{$config.polaroid_width/2-6}>px; height: <{$img_height/2-6}>px;" alt="">
                        <{/if}>
                        <{if $cate.albums.2.image_url|default:false}>
                            <img src="<{$cate.albums.2.image_url|escape}>" class="thumb-cate-img" style="margin:4px 3px 3px 0px; width: <{$config.polaroid_width/2-6}>px; height: <{$img_height/2-6}>px;" alt=""><br>
                        <{/if}>
                        <{if $cate.albums.3.image_url|default:false}>
                            <img src="<{$cate.albums.3.image_url|escape}>" class="thumb-cate-img" style="margin:0px 4px 3px 4px; width: <{$config.polaroid_width-8}>px; height: <{$img_height/2-6}>px;" alt="">
                        <{/if}>
                        <span class="visually-hidden"><{$cate.title}></span>
                    <{elseif $cate.albums_num>=4}>
                        <{if $cate.albums.1.image_url|default:false}>
                            <img src="<{$cate.albums.1.image_url|escape}>" class="thumb-cate-img" style="margin:4px 0px 3px 4px; width: <{$config.polaroid_width/2-7}>px; height: <{$img_height/2-7}>px;" alt="">
                        <{/if}>
                        <{if $cate.albums.2.image_url|default:false}>
                            <img src="<{$cate.albums.2.image_url|escape}>" class="thumb-cate-img" style="margin:4px 3px 3px 0px; width: <{$config.polaroid_width/2-7}>px; height: <{$img_height/2-7}>px;" alt=""><br>
                        <{/if}>
                        <{if $cate.albums.3.image_url|default:false}>
                            <img src="<{$cate.albums.3.image_url|escape}>" class="thumb-cate-img" style="margin:0px 0px 3px 4px; width: <{$config.polaroid_width/2-7}>px; height: <{$img_height/2-7}>px;" alt="">
                        <{/if}>
                        <{if $cate.albums.4.image_url|default:false}>
                            <img src="<{$cate.albums.4.image_url|escape}>" class="thumb-cate-img" style="margin:0px 3px 3px 0px; width: <{$config.polaroid_width/2-7}>px; height: <{$img_height/2-7}>px;" alt="">
                        <{/if}>
                        <span class="visually-hidden"><{$cate.title}></span>
                    <{/if}>
                </a>
                <div class="polaroid-container">
                    <a href="index.php?csn=<{$cate.csn}>"><{$cate.title}></a>
                </div>
            </div>
        <{/foreach}>
    </div>
<{/if}>

<{if $all_tad_gphotos|default:false}>
    <{if $tad_gphotos_adm|default:false or $create_album|default:false}>
        <{$delete_tad_gphotos_func|default:''}>
    <{/if}>

    <div id="tad_gphotos_save_msg" class="mod-status-msg" role="status" aria-live="polite"></div>
    <div id="sort" class="mod-grid">
        <{foreach from=$all_tad_gphotos item=data}>
            <div id="album_sn_<{$data.album_sn}>" class="polaroid" style="width: <{$config.polaroid_width}>px; height: <{$config.polaroid_height}>px; margin: <{$config.polaroid_margin_y}>px <{$config.polaroid_margin_x}>px;">
                <a href="index.php?album_sn=<{$data.album_sn}>" class="d-block text-decoration-none">
                    <img src="<{$data.cover.image_url|default:'https://imagefaker.access.mx.com/220x190/?retina=1&text=>__<&font=noto'|escape}>" id="tr_<{$data.album_sn}>" class="thumb-img" style="height: <{$img_height|default:''}>px;" alt=""><span class="visually-hidden"><{$data.album_name}></span>
                </a>
                <div class="polaroid-container">
                    <p><{$data.album_name}></p>
                </div>
            </div>
        <{/foreach}>
    </div>

    <{if $tad_gphotos_adm|default:false or $create_album|default:false}>
        <div class="mod-actions justify-content-end mt-3">
            <{if $csn|default:0}>
                <a href="<{$xoops_url}>/modules/tad_gphotos/admin/main.php?op=tad_gphotos_add_cate_form&amp;csn=<{$csn|default:0}>" class="btn btn-warning"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._MD_TADGPHOTOS_CATE_FORM}></a>
            <{/if}>
            <a href="<{$xoops_url}>/modules/tad_gphotos/index.php?op=tad_gphotos_form&amp;csn=<{$csn|default:0}>" class="btn btn-primary"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MD_TADGPHOTOS_ADD}></a>
        </div>
    <{/if}>

    <div class="mt-4"><{$bar|default:''}></div>
<{else}>
    <{if $tad_gphotos_adm|default:false or $create_album|default:false}>
        <div class="mod-actions justify-content-end mt-3">
            <a href="<{$xoops_url}>/modules/tad_gphotos/index.php?op=tad_gphotos_form&amp;csn=<{$csn|default:0}>" class="btn btn-primary"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MD_TADGPHOTOS_ADD}></a>
        </div>
    <{/if}>
<{/if}>

<{if $create_album|default:false}>
    <script type="text/javascript">
        $(document).ready(function(){
            $('#sort').sortable({ opacity: 0.6, cursor: 'move', update: function() {
                var order = $(this).sortable('serialize') + '&op=save_sort&XOOPS_TOKEN_REQUEST=<{$ajax_token|default:""|escape:"url"}>';
                $.post('ajax.php', order, function(theResponse){
                    $('#tad_gphotos_save_msg').text(theResponse);
                });
            }
            });
        });
    </script>
<{/if}>