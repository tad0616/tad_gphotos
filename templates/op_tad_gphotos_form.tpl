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

<form action="<{$action|default:''}>" method="post" id="myForm" enctype="multipart/form-data">

    <!--相簿網址-->
    <div class="row mb-3">
        <label for="album_url" class="col-form-label">
            <{$smarty.const._MD_TADGPHOTOS_ALBUM_URL}>
        </label>
        <div>
            <input type="url" name="album_url" id="album_url" class="form-control border-primary validate[required , custom[url]]" value="<{$album_url|default:''}>" placeholder="<{$smarty.const._MD_TADGPHOTOS_ALBUM_URL_DEMO}>" required>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-6">
            <!--相簿名稱-->
            <div class="row mb-3">
                <label for="album_name" class="col-form-label">
                    <{$smarty.const._MD_TADGPHOTOS_ALBUM_NAME}>
                </label>
                <div>
                    <input type="text" name="album_name" id="album_name" class="form-control" value="<{$album_name|default:''}>" placeholder="<{$smarty.const._MD_TADGPHOTOS_ALBUM_NAME}><{$smarty.const._MD_TADGPHOTOS_ALBUM_NAME_HELP}>">
                </div>
            </div>
        </div>
        <div class="col-sm-6">
            <!--相簿分類-->
            <div class="row mb-3">
                <label for="csn" class="col-form-label">
                    <{$smarty.const._MD_TADGPHOTOS_CSN}>
                </label>
                <div>
                    <select name="csn" id="csn" class="form-select validate[required]">
                        <option value=""><{$smarty.const._MD_TADGPHOTOS_UNCATEGORIZED}></option>
                        <{$cate_options|default:''}>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="alert alert-info tad-gphotos-help">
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
