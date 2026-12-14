<script type="text/javascript">
    $(document).ready(function(){
        $('#album_url').on('change', function(){
            var p = /^https:\/\/photos\.app\.goo\.gl/i;
            var url = $('#album_url').val();
            if(p.test(url)){
                alert('<{$smarty.const._MD_TADGPHOTOS_URL_ALERT}>');
                $('#album_url').val('');
            }
        });
    });
</script>

<div class="mod-header">
    <h2 class="mod-header-title"><{$smarty.const._MD_TADGPHOTOS_ADD}></h2>
</div>

<div class="mod-panel">
    <form action="<{$action|default:''}>" method="post" id="myForm" enctype="multipart/form-data">

        <!--相簿網址-->
        <div class="mb-3">
            <label for="album_url" class="form-label fw-semibold">
                <{$smarty.const._MD_TADGPHOTOS_ALBUM_URL}>
            </label>
            <input type="url" name="album_url" id="album_url" class="form-control validate[required , custom[url]]" value="<{$album_url|default:''}>" placeholder="<{$smarty.const._MD_TADGPHOTOS_ALBUM_URL_DEMO}>" required>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <!--相簿名稱-->
                <label for="album_name" class="form-label fw-semibold">
                    <{$smarty.const._MD_TADGPHOTOS_ALBUM_NAME}>
                </label>
                <input type="text" name="album_name" id="album_name" class="form-control" value="<{$album_name|default:''}>" placeholder="<{$smarty.const._MD_TADGPHOTOS_ALBUM_NAME}><{$smarty.const._MD_TADGPHOTOS_ALBUM_NAME_HELP}>">
            </div>
            <div class="col-md-6">
                <!--相簿分類-->
                <label for="csn" class="form-label fw-semibold">
                    <{$smarty.const._MD_TADGPHOTOS_CSN}>
                </label>
                <select name="csn" id="csn" class="form-select validate[required]">
                    <option value=""><{$smarty.const._MD_TADGPHOTOS_UNCATEGORIZED}></option>
                    <{$cate_options|default:''}>
                </select>
            </div>
        </div>

        <div class="tad-gphotos-help mb-3">
            <{$smarty.const._MD_TADGPHOTOS_ALBUM_URL_HEPL}>
        </div>

        <div class="bar">
            <{if $tad_gphotos_adm|default:false}>
                <input type="hidden" name="uid" value="<{$uid|default:''}>">
            <{/if}>

            <{$token_form|default:''}>

            <input type="hidden" name="op" value="<{$next_op|default:''}>">
            <input type="hidden" name="album_sn" value="<{$album_sn|default:''}>">
            <button type="submit" class="btn btn-primary"><i class="fa fa-floppy-disk" aria-hidden="true"></i> <{$smarty.const._TAD_SAVE}></button>
        </div>
    </form>
</div>
