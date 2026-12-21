<{if $block.content|default:false}>
    <{$block.css|default:''}>
    <div class="mod-tad-gphotos">
        <div id="tad_gphotos_thumbs_<{$block.album_sn}>" class="mod-grid mod-grid-center">
            <{foreach from=$block.content item=data}>
                <div class="polaroid" style="width: <{$block.width}>px; height: <{$block.height}>px; margin: 8px;">
                    <a href="<{$data.image_link|escape}>" target="_blank" rel="noopener noreferrer" class="d-block text-decoration-none">
                        <img src="<{$data.image_url|escape}>" id="img_<{$data.image_sn}>" class="thumb-img" style="height: <{$block.height}>px;" alt=""><span class="visually-hidden"><{if $data.image_description|default:false}><{$data.image_description|strip_tags|escape}><{else}><{$block.album_name|default:''|escape}><{/if}>（<{$smarty.const._MB_TAD_GPHOTOS_NEW_WINDOW}>）</span>
                    </a>
                </div>
            <{/foreach}>
        </div>
        <div class="text-end mt-2">
            <a href="<{$xoops_url}>/modules/tad_gphotos/index.php?album_sn=<{$block.album_sn}>" class="btn btn-sm btn-outline-dark">
                <{$smarty.const._MB_TAD_GPHOTOS_MORE_PHOTOS}>
            </a>
        </div>
    </div>
<{/if}>