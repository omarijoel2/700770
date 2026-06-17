<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>SUYENGA MEDIA | <?=$title?></title>
    <link rel="stylesheet" type="text/css" href="<?=base_url('assets/style.css')?>" media="screen">
    <link rel="stylesheet" href="http://code.jquery.com/ui/1.10.3/themes/smoothness/jquery-ui.css" />

    <script src="http://code.jquery.com/jquery-1.9.1.js"></script>
    <script src="http://code.jquery.com/ui/1.10.3/jquery-ui.js"></script>

    <!-- DataTables -->
    <script src="<?php echo base_url('assets/js/datatables.net/js/jquery.dataTables.min.js') ?>"></script>
    <script src="<?php echo base_url('assets/js/datatables.net-bs/js/dataTables.bootstrap.min.js') ?>">
    </script>
    <style>
    </style>
    <!-- Include the theme stylesheet in the <head> section  -->
    <script>
    $(function() {
        $("#datepicker").datepicker();
        $('#datepicker').val(date);
    });
    </script>
    <script>
    $(document).ready(function() {
        $("#txtFromDate").datepicker({
            numberOfMonths: 2,
            onSelect: function(selected) {
                $("#txtToDate").datepicker("option", "minDate", selected)
            }
        });
        $("#txtToDate").datepicker({
            numberOfMonths: 2,
            onSelect: function(selected) {
                $("#txtFromDate").datepicker("option", "maxDate", selected)
            }
        });
    });
    </script>
    <script>
    function countChar(val) {
        var len = val.value.length;
        if (len >= 159) {
            val.value = val.value.substring(0, 159);
        } else {
            $('#charNum').text(159 - len);
        }
    };
    </script>
    <style>
    .alert {
        margin: 10px;
    }

    .alert.danger {
        padding: 20px;
        background-color: #f44336;
        color: white;
    }

    .alert.success {
        padding: 20px;
        background-color: #04AA6D;
        color: white;
    }

    .alert.info {
        padding: 20px;
        background-color: #004E64;
        color: white;
    }

    .alert.warning {
        padding: 20px;
        background-color: #ff9800;
        color: white;
    }

    .closebtn {
        margin-left: 15px;
        color: white;
        font-weight: bold;
        float: right;
        font-size: 22px;
        line-height: 20px;
        cursor: pointer;
        transition: 0.3s;
    }

    .closebtn:hover {
        color: black;
    }

    .button-link {
        display: inline-block;
        margin-bottom: 0;
        font-weight: 400;
        text-align: center;
        white-space: nowrap;
        vertical-align: middle;
        -ms-touch-action: manipulation;
        touch-action: manipulation;
        cursor: pointer;
        background-image: none;
        border: 1px solid transparent;
        padding: 6px 12px;
        font-size: 14px;
        line-height: 1.42857143;
        border-radius: 4px;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
        margin-top: 5px;
        ;
        margin-left: 5px;
        margin-right: 5px;
        overflow: visible;
        text-decoration: none;
        position: inherit;


    }

    .button-link.danger {
        color: #fff;
        background-color: #f44336;
        border-color: #f44336;
        font-weight: bold;
        letter-spacing: 0.05em;
        border-radius: 0;
    }

    .button-link.success {
        color: #fff;
        background-color: #04AA6D;
        border-color: #04AA6D;
        font-weight: bold;
        letter-spacing: 0.05em;
        border-radius: 0;
    }

    .button-link.info {
        color: #fff;
        background-color: #004E64;
        border-color: #004E64;
        font-weight: bold;
        letter-spacing: 0.05em;
        border-radius: 0;
    }

    .button-link.warning {
        color: #fff;
        background-color: #ff9800;
        border-color: #ff9800;
        font-weight: bold;
        letter-spacing: 0.05em;
        border-radius: 0;
    }

    .button-link.danger:hover,
    .button-link.danger:active,
    .button-link.danger:focus,
    .button-link.danger.active {
        background: #f44336;
        color: #ffffff;
        border-color: #f44336;
    }

    .button-link.success:hover,
    .button-link.success:active,
    .button-link.success:focus,
    .button-link.success.active {
        background: #04AA6D;
        color: #ffffff;
        border-color: #04AA6D;
    }


    .button-link.info:hover,
    .button-link.info:active,
    .button-link.info:focus,
    .button-link.info.active {
        background: #004E64;
        color: #ffffff;
        border-color: #004E64;
    }

    .button-link.warning:hover,
    .button-link.warning:active,
    .button-link.warning:focus,
    .button-link.warning.active {
        background: #ff9800;
        color: #ffffff;
        border-color: #ff9800;
    }

    table.ttable {
        border-collapse: collapse;
        border-spacing: 0;
        width: 100%;
        border: 1px solid #ddd;
    }

    td.tdata {
        text-align: center;
    }
    table.ttable tr:nth-child(even){background-color: #f2f2f2}
    </style>
</head>