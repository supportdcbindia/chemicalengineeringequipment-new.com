jQuery(document).ready(function() {
    // =================
    $('.dd').nestable({
        collapseBtnHTML: false
    });

    $(document).on('change', '.dd', function() {
        var menuData = $('.dd').nestable('serialize');
        $.ajax({
            url: "index.php?dxm=front_menu&dxc=back&dxa=menuupdate",
            method: 'POST',
            data: {
                menuJsonData: menuData
            },
            success: function(data) {
                // console.log(data);
                console.log('updatemenu')
            }
        });
    });

    $(document).on('change', '#menu_role', function() {
        var menu_type_id = $(this).find(':selected').val();
        $('input[name=menu_type_id]').val(menu_type_id);

        $.ajax({
            url: "index.php?dxm=front_menu&dxc=back&dxa=ajaxMenuTree",
            method: 'POST',
            type: "html",
            data: {
                menu_type_id: menu_type_id
            },
            success: function(data) {
                $('#change-menu-type').find('option').remove();
                $('#change-menu-type').html('<option value="0">None</option> ' + data);
            }
        });

        $.ajax({
            url: "index.php?dxm=front_menu&dxc=back&dxa=ajaxMenuList",
            method: 'POST',
            type: "html",
            data: {
                menu_type_id: menu_type_id
            },
            success: function(data) {
                $('.dd').html(data);
            }
        });

    });

    // Add
    $('#menu-custom-form').validate({
        rules: {
            url: "required",
            name: "required",
            menu_type: "required",
            menu_type_id: "required"
        },
        messages: {
            url: "This field is required.",
            name: "This field is required.",
            menu_type: "This field is required."
        },
        submitHandler: function(form) {
            $.ajax({
                url: "index.php?dxm=front_menu&dxc=back&dxa=ajaxadd",
                method: 'POST',
                data: $('#menu-custom-form').serialize(),
                success: function(data) {
					console.log(data);
                    var obj = JSON.parse(data);
                    if ('notification' in obj) {
                        $('.notification').empty();
                        $('.notification').html(obj.notification)
                    } else {
                        $('#change-menu-type').find('option').remove();
                        $('#change-menu-type').html('<option value="0">None</option> ' + obj.menutree);
                        $('.dd').html(obj.menutreelist);
                        $('.notification').empty();
                    }
                }
            });
        }
    });

    // Edit
    $(document).on("click", ".dd .editMenuBtn", function() {
        console.log("click edit")
        var info = JSON.parse($(this).attr("info"));

        var url = $("#menu-edit-form").attr("action");

        $("#EditModal input[name=url]").val(info.url);
        $("#EditModal input[name=name]").val(info.name);
        $("#EditModal input[name=menu_id]").val(info.id);
        $("#EditModal").modal("show");
    });

    $('#menu-edit-form').validate({
        rules: {
            url: "required",
            name: "required",
        },
        messages: {
            url: "This field is required.",
            name: "This field is required.",
        },
        submitHandler: function(form) {
            $.ajax({
                url: "index.php?dxm=front_menu&dxc=back&dxa=ajaxedit",
                method: 'POST',
                data: $('#menu-edit-form').serialize(),
                success: function(data) {
                    var obj = JSON.parse(data);
                    $('#change-menu-type').find('option').remove();
                    $('#change-menu-type').html('<option value="0">None</option> ' + obj.menutree);
                    $('.dd').html(obj.menutreelist);
                    $("#EditModal").modal("hide");
                }
            });
        }
    });

    // Delete
    $(document).on('click', '.dd .delete-btn', function() {
        var menuId = $(this).attr('data-menu-id');
        console.log(menuId);
        $(this).closest('li').remove();
        $.ajax({
            url: "index.php?dxm=front_menu&dxc=back&dxa=ajaxdelete",
            method: 'POST',
            data: { menuId: menuId },
            success: function(data) {
                var obj = JSON.parse(data);
                $('#change-menu-type').find('option').remove();
                $('#change-menu-type').html('<option value="0">None</option> ' + obj.menutree);
                $('.dd').html(obj.menutreelist);
                $("#EditModal").modal("hide");
            }
        });
    });

});