<{if $block.content|default:false}>
    <{$block.css|default:''}>
    <div class="mod-tad-gphotos">
        <{if $block.display|default:''=='cover'}>
            <div class="text-center">
                <{foreach from=$block.content item=data}>
                    <div class="polaroid" style="width: <{$block.width}>px; height: <{$block.height}>px; margin: 8px;">
                        <a href="<{$xoops_url}>/modules/tad_gphotos/index.php?album_sn=<{$data.album_sn}>" class="d-block text-decoration-none">
                            <img src="<{$data.cover.image_url|default:'https://imagefaker.access.mx.com/220x190/?retina=1&text=>__<&font=noto'|escape}>" class="thumb-img" style="height: <{$block.img_height}>px;" alt=""><span class="visually-hidden"><{$data.album_name|escape}></span>
                        </a>
                        <div class="polaroid-container">
                            <p><{$data.album_name|escape}></p>
                        </div>
                    </div>
                <{/foreach}>
            </div>
        <{elseif $block.content|default:false}>
            <ul class="vertical_menu list-unstyled mb-2">
                <{foreach from=$block.content item=data}>
                    <li class="py-1">
                        <a class="mod-album-link" href="<{$xoops_url}>/modules/tad_gphotos/index.php?album_sn=<{$data.album_sn}>"><{$data.album_name|escape}></a>
                    </li>
                <{/foreach}>
            </ul>
        <{/if}>
        <div class="text-end mt-2">
            <a href="<{$xoops_url}>/modules/tad_gphotos/index.php" class="btn btn-sm btn-outline-dark"><{$smarty.const._MB_TAD_GPHOTOS_MORE_ALBUMS}></a>
        </div>
    </div>
<{/if}>