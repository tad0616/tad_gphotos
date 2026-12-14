<{if $block.content|default:false}>
    <style>
        .GP_div {
            height: <{$block.height}>px;
            margin: 0 auto;
            overflow: hidden;
            white-space: nowrap;
        }

        .GP_div img {
            height: <{$block.height}>px;
            margin: auto 0px;
        }

        #GP_begin<{$block.album_sn}>, #GP_end<{$block.album_sn}>, #GP_begin<{$block.album_sn}> ul, #GP_end<{$block.album_sn}> ul, #GP_begin<{$block.album_sn}> ul li, #GP_end<{$block.album_sn}> ul li {
            display: inline;
        }
    </style>
    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            var container = document.getElementById('google_photo_scrolldiv<{$block.album_sn}>');
            var GP_div = document.getElementById('GP_div<{$block.album_sn}>');
            var GP_begin = document.getElementById('GP_begin<{$block.album_sn}>');
            var GP_end = document.getElementById('GP_end<{$block.album_sn}>');
            var toggleBtn = document.getElementById('GP_toggle_<{$block.album_sn}>');
            if (!container || !GP_div || !GP_begin || !GP_end) {
                return;
            }
            GP_div.style.width = container.clientWidth + 'px';
            GP_end.innerHTML = GP_begin.innerHTML;
            GP_end.setAttribute('aria-hidden', 'true');
            GP_end.querySelectorAll('a').forEach(function(a){ a.setAttribute('tabindex', '-1'); });

            var speed = parseInt('<{$block.speed}>', 10) || 10;
            var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var paused = reducedMotion;
            var timer = null;

            function marqueeStep() {
                if (GP_end.offsetWidth - GP_div.scrollLeft <= 0) {
                    GP_div.scrollLeft -= GP_begin.offsetWidth;
                } else {
                    GP_div.scrollLeft++;
                }
            }

            function startMarquee() {
                if (!timer && !paused) {
                    timer = setInterval(marqueeStep, speed);
                }
            }

            function stopMarquee() {
                if (timer) {
                    clearInterval(timer);
                    timer = null;
                }
            }

            if (toggleBtn) {
                toggleBtn.setAttribute('aria-pressed', paused ? 'true' : 'false');
                toggleBtn.textContent = paused ? '<{$smarty.const._MB_TAD_GPHOTOS_PLAY|escape:"javascript"}>' : '<{$smarty.const._MB_TAD_GPHOTOS_PAUSE|escape:"javascript"}>';
                toggleBtn.addEventListener('click', function() {
                    paused = !paused;
                    toggleBtn.setAttribute('aria-pressed', paused ? 'true' : 'false');
                    toggleBtn.textContent = paused ? '<{$smarty.const._MB_TAD_GPHOTOS_PLAY|escape:"javascript"}>' : '<{$smarty.const._MB_TAD_GPHOTOS_PAUSE|escape:"javascript"}>';
                    if (paused) {
                        stopMarquee();
                    } else {
                        startMarquee();
                    }
                });
            }

            GP_div.addEventListener('mouseenter', stopMarquee);
            GP_div.addEventListener('mouseleave', startMarquee);
            GP_div.addEventListener('focusin', stopMarquee);
            GP_div.addEventListener('focusout', startMarquee);

            startMarquee();
        });
    </script>

    <div class="mod-tad-gphotos">
        <div id="google_photo_scrolldiv<{$block.album_sn}>">
            <div id="GP_div<{$block.album_sn}>" class="GP_div">
                <div id="GP_begin<{$block.album_sn}>">
                    <ul class="list-unstyled m-0 p-0">
                        <{foreach from=$block.content item=data}>
                            <li>
                                <a href="<{$data.image_link|escape}>" data-photo="<{$data.image_link|escape}>" data-sn="<{$data.image_sn}>" target="_blank" rel="noopener noreferrer" class="text-decoration-none">
                                    <img src="<{$data.image_url|escape}>" alt=""><span class="visually-hidden"><{if $data.image_description|default:false}><{$data.image_description|strip_tags|escape}><{else}><{$block.album_name|escape}><{/if}>（<{$smarty.const._MB_TAD_GPHOTOS_NEW_WINDOW}>）</span>
                                </a>
                            </li>
                        <{/foreach}>
                    </ul>
                </div>
                <div id="GP_end<{$block.album_sn}>"></div>
            </div>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-2">
            <button type="button" id="GP_toggle_<{$block.album_sn}>" class="btn btn-sm btn-outline-dark" aria-pressed="false"><{$smarty.const._MB_TAD_GPHOTOS_PAUSE}></button>
            <a href="<{$xoops_url}>/modules/tad_gphotos/index.php?album_sn=<{$block.album_sn}>" class="btn btn-sm btn-outline-dark"><{$smarty.const._MB_TAD_GPHOTOS_MORE_PHOTOS}></a>
        </div>
    </div>
<{/if}>