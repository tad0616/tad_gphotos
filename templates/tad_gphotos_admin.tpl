<div class="container-fluid mod-tad-gphotos mod-tad-gphotos-admin py-2">
    <{include file="$xoops_rootpath/modules/tad_gphotos/templates/op_`$now_op`.tpl"}>
</div>

<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function(){
        if (window.bootstrap && window.bootstrap.Tooltip) {
            document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function(el){
                new bootstrap.Tooltip(el);
            });
        }
    });
</script>