<?php 
    foreach($language as $key => $value)
        $language[$key]['translate'] = label($value['name']);
?>
<script type="text/javascript">
    var fcpath = '<?= str_replace('\\','/',FCPATH) ?>';
    var base_url = '<?= base_url() ?>';
    var language =  JSON.parse('<?= json_encode($language) ?>');
    var lang = '<?= get_language() ?>';
    var lang_name = '<?= $clanguage['name'] ?>';
    var lalert_delete = '<?= label('alert_delete') ?>';
    var lconfirm_delete = '<?= label('confirm_delete') ?>';

    <?php if($this->session->flashdata('alertMessage')){ ?>
        var alertType = '<?= $this->session->flashdata('alertType') ?>';
        var alertMessage = '<?= $this->session->flashdata('alertMessage') ?>';
    <?php } ?>
</script>