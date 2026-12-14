<{if $all_tad_gphotos_images|default:false}>
    <h3 class="visually-hidden"><{$smarty.const._MD_TADGPHOTOS_HOME}></h3>

    <div id="tad_gphotos_images_sort" class="mod-grid">
        <{foreach from=$all_tad_gphotos_images item=data}>
            <div class="polaroid" style="width: <{$config.polaroid_width}>px; height: <{$config.polaroid_height}>px; margin: <{$config.polaroid_margin_y}>px <{$config.polaroid_margin_x}>px;">
                <a href="<{$data.image_link}>" target="_blank" rel="noopener noreferrer" class="d-block text-decoration-none">
                    <img src="<{$data.image_url}>" id="tr_<{$data.image_sn}>" class="thumb-img" style="height: <{$img_height|default:''}>px;" alt=""><span class="visually-hidden"><{$data.image_alt|default:$album_name}>（<{$smarty.const._MD_TADGPHOTOS_NEW_WINDOW}>）</span>
                </a>
                <div class="polaroid-container">
                    <p id="gphoto<{$data.image_sn}>"><{$data.image_description}></p>
                </div>
            </div>
        <{/foreach}>
    </div>

    <div class="mt-4"><{$bar|default:''}></div>
<{else}>
    <h3 class="visually-hidden"><{$smarty.const._TAD_EMPTY}></h3>
    <div class="mod-empty-state">
        <{if $tad_gphotos_adm|default:false or $create_album|default:false}>
            <a href="<{$xoops_url}>/modules/tad_gphotos/index.php?op=tad_gphotos_form&amp;csn=<{$csn|default:0}>" class="btn btn-primary"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MD_TADGPHOTOS_ADD}></a>
        <{else}>
            <p class="h5 mb-0"><{$smarty.const._TAD_EMPTY}></p>
        <{/if}>
    </div>
<{/if}>
