<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Phone Book System</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="<?php echo base_url()?>/plugins/fontawesome-free/css/all.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo base_url()?>/dist/css/adminlte.min.css">

  <!-- custom css-->
  <link rel="stylesheet" href="<?php echo base_url()?>/dist/css/style.css">

  <!-- jQuery -->
<script src="<?php echo base_url()?>/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap -->
<script src="<?php echo base_url()?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- script for multiple phone number-->
<!-- <script src="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/js/bootstrap.min.js"></script>
<script src="//code.jquery.com/jquery-1.11.1.min.js"></script> -->
</head>
<body class="hold-transition sidebar-mini layout-navbar-fixed layout-footer-fixed">

<div class="wrapper">

<?php 

// include_once "addModal.php";
include_once "editModal.php"; 
include_once "deleteModal.php";
include_once "addM.php";
?>

  <!-- Header -->
  <?php $this->load->view('header'); ?>
  <!-- End Header -->

  <!-- Left nav-sidebar -->
  <?php $this->load->view('sidebar'); ?>
  <!-- Left nav-sidebar end -->
  <br>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">  
    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
              <div class="col-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title"><b>LIST OF CONTACT</b></h3>
                    </div>
                    <div class="card-body">

                      <div class="row" style="padding-bottom: 5px;" >
                        <div class="col-sm-10">
                          <button title="Add Contact" class="fcbtn btn btn-outline btn-info btn-1e btn-xs" data-toggle="modal" data-target="#modal-add-contact" style="border-radius: .70rem;"><i class="nav-icon fas fa-user-plus"></i></button>
                        </div>
                        <div class="col-sm-2">
                          
                        </div>  
                    </div>

                      <form method='post' action="<?php echo base_url().'index.php/Contact_Controller/loadRecord'?>" align="right">
                         <input type='text' name='search' value='<?= $search ?>'><input type='submit' name='submit' value='Search'>
                       </form>

                       <?php $this->load->view('flash'); ?>

                      <!-- content -->
                        <table id="contactTable">
                          <thead>
                            <tr>
                              <th width="5%">No</th>
                              <th width="40%">Name</th>
                              <th width="35%">Phone Details</th>
                              <th class="action" width="20%">Action</th>
                            </tr>
                          </thead>

                          <tbody>
                            <?php $bil = $row+1;
                                    foreach ($result as $row) { 

                                    // $pNum = $row->phoneNum;
                                    // $pType = $row->phoneType;

                                    $arrayPhoneType = explode(',', $row->phoneType);
                                    $arrayPhoneNum = explode(',', $row->phoneNum);

                                    ?>
                            <tr>
                              <td><?php echo $bil; ?></td>
                              <td><?php echo $row->name; ?></td>
                              <td><?php foreach(array_combine($arrayPhoneType, $arrayPhoneNum) as $f => $n) {
                                    echo '<span class="padDetail">'.$f.' : '.$n.'</span>';
                                    echo "<br/>";
                                }?>
                              </td>
                              <td class="action">
                                <a href="javascript:;" style="font-size: 18px; padding:3px 8px" class="btn btn-warning btn-xs btn-outline btn-1d editContact" title="Edit Contact" data="<?php echo $row->id; ?>"><i class="fas fa-edit"></i></a>
                                <a href="javascript:;" style="font-size: 18px; padding: 3px 8px" class="btn btn-danger btn-xs btn-outline btn-1d btnDelContact" data="<?php echo $row->id; ?>" data-toggle="modal" data-target="#modalDeleteContact" title="Delete Contact"><i class="fas fa-trash-alt"></i></a>
                              </td>
                            </tr>
                            <?php $bil++;} ?> 
                          </tbody>
                        </table>
                      <!-- end of content-->
                      <?= $pagination; ?>
                    </div>
                </div>
              </div>
            </div>
        </div>
    </div>
  </div>
  <!-- /.content-wrapper -->

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->

  <?php $this->load->view('footer'); ?>
  <!-- Main Footer -->

</div>

<script type="text/javascript">
  
  //Flashdata timer
  $(".alert-success").fadeTo(2000, 500).slideUp(500, function() {
      $(".alert-success").slideUp(500);
    });

    $(".alert-danger").fadeTo(2000, 500).slideUp(500, function() {
      $(".alert-danger").slideUp(500);
    });

  //delete contact
  $('#contactTable').on('click','.btnDelContact',function(){

        // get data from table if user click
        var contactID=$(this).attr('data');
        // send data into input hidden modal
        $('#contact_id').val(contactID);        

    });

  //Reset value of input when popup is closed
  $(".modal").on("hidden.bs.modal", function(){
    $(".modal-body input").val("");
});

  ////Remove appending input for phone number
  $(".modal").on("hidden.bs.modal", function(){
    $(".tests").remove();
});

   //edit modal staff detail
    $('#contactTable').on('click','.editContact',function(){

      var id_contact=$(this).attr('data'); // dapatkan id_contact dari table
      $('#modal-view-contact').modal('show');

      $.ajax({

          type: 'ajax',
          method:'get',
          url   :'<?php echo base_url().'index.php/Contact_Controller/findContact'?>',
          data  : {id_contact:id_contact},
          async : false,
          dataType:'json',

          success: function(data){
            
            $('div.test input[name=nama]').val(data.name);
            $('input[name=contactID]').val(data.id);

            var nphone = data.phoneNum;
            var type = data.phoneType;
            var splitPhone=nphone.split(',');
            var splitType=type.split(',');

            $.each(splitPhone, function(index, value) {
              // $("#myList").append("<li>" + value + "</li>");
              // $("div#testing").append("<input type='text' class='form-control' name='phone' value='"+value+"' required></input>");

            $("div#inputPhone").append(''+
            '<div class="tests" style="width: 100%">'+
              '<div class="input-group phone-input">'+
                '<span class="input-group-btn">'+
                    '<button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><span class="type-text">'+splitType[index]+'</span> <span class="caret"></span></button>'+
                    '<ul class="dropdown-menu" role="menu">'+
                      '<li><a class="changeType" href="javascript:;" data-type-value="Home">Home</a></li>'+
                      '<li><a class="changeType" href="javascript:;" data-type-value="Mobile">Mobile</a></li>'+
                      '<li><a class="changeType" href="javascript:;" data-type-value="Fax">Fax</a></li>'+
                      
                    '</ul>'+
                  '</span>'+
                  '<input type="text" name="phone[]" value="'+splitPhone[index]+'" class="form-control" placeholder="eg. 0137384901" onkeypress="return onlyNumberKey(event)" required/>'+
                  '<input type="hidden" id="type" name="type[]" class="type-input" value="'+splitType[index]+'" />'+
                  '<span class="input-group-btn">'+
                    '<button class="btn btn-danger btn-remove-phone" type="button"><span><i class="nav-icon fas fa-times"></i></span></button>'+
                  '</span>'+
                '</div>'+
            '</div>');

            });

          }

      });// end ajax


    });
</script>

<!-- AdminLTE -->
<script src="<?php echo base_url()?>/dist/js/adminlte.js"></script>

</body>
</html>