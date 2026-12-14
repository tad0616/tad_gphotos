<div class="mod-tad-gphotos">
    <{$toolbar|default:''}>
    <{if $now_op|default:false}>
        <{include file="$xoops_rootpath/modules/tad_gphotos/templates/op_`$now_op`.tpl"}>
    <{/if}>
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