jQuery(document).ready(function() {

    var dataTable = $('#unit_wise_featuresList').DataTable({
        'lengthMenu': [10, 50, 100, 150, 200],
        'columnDefs': [{
                "targets": 0,
                "orderable": false
            },
            {
                "targets": 4,
                "orderable": false
            }
        ],
        "order": [
            [1, 'desc']
        ],
        "processing": true,
        "serverSide": true,
        "ajax": {
            url: "index.php?dxm=unit_wise_features&dxc=back&dxa=jsonlist", // json datasource
            type: "post", // method  , by default get
            error: function() {}
        }
    });


    jQuery(document).on("click", '.confirmdelete', function(event) {
        event.preventDefault();
        dlink = jQuery(this).attr('href');
        jQuery.confirm({
            title: 'Confirm!',
            content: 'Are you sure?',
            buttons: {
                Confirm: {
                    btnClass: 'btn-primary',
                    action: function() {
                        location.href = dlink;
                    },
                },
                Cancel: function() {

                },
            }
        });
    });

    jQuery('#unit_wise_featuresList').on('click', '#check-all, .chb_delete', function() {
        if (jQuery('.chb_delete').is(':checked')) { jQuery('.multidelete').removeClass('d-none'); } else { jQuery('.multidelete').addClass('d-none'); }
    });

    jQuery('.multidelete').bind('click', function() {
        jQuery('#bulk_action').attr('value', 'bulkdelete');
        if (confirm('Do you really want to delete selected records?')) {
            jQuery('#frmBolkAction').submit();
        }
    });

    jQuery('#check-all').bind('click', function() {
        var checkBoxes = $('.checkbox-cell input');
        checkBoxes.prop('checked', !checkBoxes.prop('checked'));

    });
});