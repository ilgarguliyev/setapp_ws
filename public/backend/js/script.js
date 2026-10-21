$(document).ready(function() {
    $("nav .nav-left .menu").on("click",function(){
        let url = $(this).data('url');
        location.href = url;
    });

    let windowWidth = $(window).width();
    if(windowWidth < 769)
        $("main").addClass('deactive');

    $('.lang-link').on("click",function(){
        let href = $(this).attr("href");

        $(this).parents(".lang-tab").find(".lang-link").removeClass("active");
        $(this).addClass("active");

        $(this).parents(".lang-tab").siblings(".tab-content").find(".tab-pane").removeClass("active");
        $(this).parents(".lang-tab").siblings(".tab-content").find(href).addClass("active");
    })

    $(".form-password span").on("click",function(){
        let type = $(this).siblings("input").attr("type");
        if(type == 'password')
            $(this).siblings("input").attr("type","text");
        else
            $(this).siblings("input").attr("type","password");
    })

    if($(".form-content .error-note").length > 0)
        $(".form-content .error-note").parent('.form-group').addClass('form-error');

    $(document).on('change','#uploadFile',function(){
        let element = $(this);
        if(this.files && this.files[0]){
            const file = this.files[0];
            const file_name = file.name;
            const reader = new FileReader();
            reader.onloadend = () => {
                let url = base_url + 'dashboard/file/set';
                let path = $(this).data('path');
                let file = reader.result.replace('data:', '').replace(/^.+,/, '');
                let file_old = element.siblings("input[type='hidden']").val();
                $.ajax({
                    url: url,
                    type: "POST",
                    data: {
                        "path": path,
                        "file": file,
                        "file_old": file_old,
                        "file_name": file_name
                    },
                    success: function(response){
                        if(response.status == 1){
                            element.siblings("input[type='hidden']").val(response.file);
                            element.parents(".upload-file").siblings("#uploadedFile").html(response.html);
                        } else {
                            alert(response.message);
                        }
                    }
                }); 
            };
            reader.readAsDataURL(file);
        }
    });

    $(document).on('change','#uploadRobot',function(){
        let element = $(this);
        if(this.files && this.files[0]){
            const file = this.files[0];
            const reader = new FileReader();
            reader.onloadend = () => {
                let url = base_url + 'dashboard/robot/set';
                let file = reader.result.replace('data:', '').replace(/^.+,/, '');
                $.ajax({
                    url: url,
                    type: "POST",
                    data: {
                        "file": file
                    },
                    success: function(response){
                        if(response.status == 1)
                            element.parents(".upload-file").siblings("#uploadedFile").html(response.html);

                        alert(response.message);
                    }
                }); 
            };
            reader.readAsDataURL(file);
        }
    });

    $('.delete-dashboard-table-row').on("click",function(){
        if(confirmDelete()){
            let url = $(this).data('url');
            let row = $(this).closest('tr');
            if(url && row){
                $.ajax({
                    type: 'POST',
                    url: url
                }).done(function(response){
                    if(response.status == 1){
                        row.next('.child').remove();
                        row.animate({opacity: 0.01});
                        setTimeout(function () {
                            row.remove();
                        },900);

                        toastr.success(lalert_delete);
                    } else {
                        toastr.error(response.message);
                    }
                });
            }
        }
    });

    $('.switch-status input[type="checkbox"]').on("change",function(){
        let el = $(this);

        let url = el.data('url');
        let id = el.data('id');
        if(url && id){
            $.ajax({
                type: 'POST',
                url: url + '/' + id
            }).done(function(response){
                if(response.status == 1){
                    toastr.success(response.message);
                } else {
                    if(el.is(':checked'))
                        el.prop('checked',false);
                    else 
                        el.prop('checked',true);

                    toastr.error(response.message);
                }
            });
        }
    });

    if($('.select2').length > 0){
        $('.select2').select2({
            theme: 'bootstrap4'
        });
    }

    if ($("#startDate").length > 0) {
        var startDate = new Pikaday({
            field: document.getElementById('startDate'),
            format: 'DD.MM.YYYY',
            yearRange: 10,
            showTime: false,
            onSelect: function(date) {
                endDate.setMinDate(date);
            }
        });

        var endDate = new Pikaday({
            field: document.getElementById('endDate'),
            format: 'DD.MM.YYYY',
            yearRange: 10,
            showTime: false,
            onSelect: function(date) {
                startDate.setMaxDate(date);
            }
        });
    }
    
    if($('#date').length){
        var date = new Pikaday({
            field: document.getElementById('date'),
            format: 'DD.MM.YYYY',
            yearRange: 10,
            showTime: false
        });
    }
    
    if($('#datetime').length){
        var dateTime = new Pikaday({
            field: document.getElementById('datetime'),
            format: 'DD.MM.YYYY',
            yearRange: 10
        });
    }

    if($('#fullEditor').length){
        CKEDITOR.replace('textEditor',{
            filebrowserUploadMethod: "form",
            filebrowserUploadUrl: base_url+'public/backend/ckeditor/upload.php?base_url='+base_url+'&fcpath='+fcpath
        });

        for(let i = 0; i < language.length; i++){
            CKEDITOR.replace('textEditor['+language[i].id+']',{
                filebrowserUploadMethod: "form",
                filebrowserUploadUrl: base_url+'public/backend/ckeditor/upload.php?base_url='+base_url+'&fcpath='+fcpath
            });
        }
    }

    if ($('#dashboard-table').length) {
        let dashboardTable = $('#dashboard-table').DataTable({
            bAutoWidth: false,
            stateSave: true,
            bStateSave: true,
            language: {
                url: base_url + '/public/backend/language/' + lang_name + '.json'
            },
            columnDefs : [
                { 
                    "type": "numeric-comma", 
                    targets: function (columnIndex, columnType) {
                        return columnType === 'num' ? columnIndex : null;
                    }
                } 
            ],
            initComplete: function (settings, json) {
                let tableWidth = $('#dashboard-table').width();
                let exactWidth = $('main').width() - $('aside').width() - 68;
                if(tableWidth > exactWidth)
                    tableWidth = exactWidth;
                $("#dashboard-table").wrap("<div style='overflow:auto; width:"+tableWidth+"px;position:relative;'></div>");            
            },
            drawCallback: function(settings) {
                let tableWidth = $('#dashboard-table').width();
                let exactWidth = $('main').width() - $('aside').width() - 68;
                if(tableWidth > exactWidth)
                    tableWidth = exactWidth;
                let length = $('#dashboard-table thead tr th').length;
                let cellWidth = tableWidth / length;
                $('#dashboard-table thead tr th').css("width", cellWidth);

                if(windowWidth > 767){
                    $("main .content .card .card-body div.dataTables_wrapper div.dataTables_length").parent().css('padding-right', '0');
                    $("main .content .card .card-body div.dataTables_wrapper div.dataTables_filter").parent().css('padding-left', '0');
                }
            }
        });
    }

    if($('#translate-table').length){
        let width = $('#translate-table').width();
        let length = $('#translate-table thead tr th').length;
        let cellWidth = width/length;
        $('#translate-table thead tr th').css("width",cellWidth);
    }
	
    if(typeof alertMessage !== 'undefined' && alertMessage){
        if(alertType == 'danger')
            toastr.error(alertMessage);
        else 
            toastr.success(alertMessage);
    }
});

function confirmDelete(){
    let x = confirm(lconfirm_delete);
    if(x)
        return true;

    return false;
}