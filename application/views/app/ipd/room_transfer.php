<!DOCTYPE html>
<html>
<head>

        <meta charset="UTF-8">
        <title>Hospital Management System</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">

  <meta property="og:site_name" content="Hospital Management System Free Trial Demo">
  <meta property="og:title" content="Hospital Management System">
  <meta property="og:type" content="website">

        <link href="<?php echo base_url()?>public/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url();?>public/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url();?>public/css/ionicons.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url();?>public/css/AdminLTE.css" rel="stylesheet" type="text/css" />
        
    </head>
    <body class="skin-blue">
        <!-- header logo: style can be found in header.less -->
        <?php require_once(APPPATH.'views/include/header.php');?>
        
        <div class="wrapper row-offcanvas row-offcanvas-left">
            
            <?php require_once(APPPATH.'views/include/sidebar.php');?>

            <!-- Right side column. Contains the navbar and content of the page -->
            <aside class="right-side">                
                <!-- Content Header (Page header) -->
                <section class="content-header">
                      <?php if($this->session->userdata('emr_viewing') == "ipd_emr_viewing"){?>	
                   <h1>IPD Patient Information</h1>
                   <ol class="breadcrumb">
                        <li><a href="<?php echo base_url()?>app/dashboard"><i class="fa fa-dashboard"></i> Home</a></li>
                        <li><a href="#">EMR sheet</a></li>
                        <li><a href="<?php echo base_url()?>app/emr/ipd">In-Patient</a></li>
                    </ol>
                    <?php }else{?>
                    <h1>IPD Patient Information</h1>
                   <ol class="breadcrumb">
                        <li><a href="<?php echo base_url()?>app/dashboard"><i class="fa fa-dashboard"></i> Home</a></li>
                        <li><a href="#">Doctor Module</a></li>
                        <li><a href="<?php echo base_url()?>app/doctor/ipd">In-Patient Master</a></li>
                        <li><a href="#">In-Patient Information</a></li>
                    </ol>
                    <?php }?>
                </section>

                <!-- Main content -->
                <section class="content">
                 <div class="row">
                 	
                     <div class="col-md-3">
                    	 <div class="box">
                         	 <div class="box-header"></div>
                        	<div class="box-body table-responsive no-padding">
                            	<table width="100%" cellpadding="3" cellspacing="3">
                                <tr>
                                	<td width="15%" valign="top" align="center">
                                    <?php
									if(!$patientInfo->picture){
										$picture = "avatar.png";	
									}else{
										$picture = $patientInfo->picture;
									}
									?>
									<img src="<?php echo base_url();?>public/patient_picture/<?php echo $picture;?>" class="img-rounded" width="86" height="81">
                                    </td>
                                    <td>
                                    	<table width="100%">
                                        <tr>
                                        	<td><u>Patient No.</u></td>
                                        </tr>
                                        <tr>
                                			<td><?php echo $patientInfo->patient_no?></td>
                                		</tr>
                                        <tr>
                                        	<td><u>Patient Name</u></td>
                                        </tr>
                                        <tr>
                                			<td><?php echo $patientInfo->name?></td>
                                		</tr>
                                        </table>
                                    </td>
                                </tr>
                                </table>
                            </div>
                            <div class="box-footer clearfix">
                            	<div style="margin-top: 15px;">
                                 <ul class="nav nav-pills nav-stacked">
                                 	<li><a href="<?php echo base_url()?>app/ipd/view/<?php echo $getOPDPatient->IO_ID;?>/<?php echo $getOPDPatient->patient_no;?>"> General Information</a></li>
                               
                                 	<li><a href="<?php echo base_url()?>app/ipd/diagnosis/<?php echo $getOPDPatient->IO_ID;?>/<?php echo $getOPDPatient->patient_no;?>"> Diagnosis</a></li>
                                 	
                                 	<li><a href="<?php echo base_url()?>app/ipd/medication/<?php echo $getOPDPatient->IO_ID;?>/<?php echo $getOPDPatient->patient_no;?>"> Medication</a></li>
                                    <li><a href="<?php echo base_url()?>app/ipd/complain/<?php echo $getOPDPatient->IO_ID;?>/<?php echo $getOPDPatient->patient_no;?>"> Complain</a></li>
                                    <li><a href="<?php echo base_url()?>app/ipd/progress_note/<?php echo $getOPDPatient->IO_ID;?>/<?php echo $getOPDPatient->patient_no;?>"> Progress Note</a></li>
                                    <li><a href="<?php echo base_url()?>app/ipd/intake_output/<?php echo $getOPDPatient->IO_ID;?>/<?php echo $getOPDPatient->patient_no;?>"> Intake/Output Record</a></li>
                                    <li><a href="<?php echo base_url()?>app/ipd/nurse_progress_note/<?php echo $getOPDPatient->IO_ID;?>/<?php echo $getOPDPatient->patient_no;?>"> Nurse Progress Note</a></li>
                                    <li><a href="<?php echo base_url()?>app/ipd/vitalSign/<?php echo $getOPDPatient->IO_ID;?>/<?php echo $getOPDPatient->patient_no;?>"> Vital Sign</a></li>
                                    <li class="active"><a href="<?php echo base_url()?>app/ipd/room_transfer/<?php echo $getOPDPatient->IO_ID;?>/<?php echo $getOPDPatient->patient_no;?>"> IP Room Transfer</a></li>
                                    
                                    <li><a href="<?php echo base_url()?>app/ipd/bed_side_procedure/<?php echo $getOPDPatient->IO_ID;?>/<?php echo $getOPDPatient->patient_no;?>"> Bed Side Procedure</a></li>
                                    <li><a href="<?php echo base_url()?>app/ipd/operation_theater/<?php echo $getOPDPatient->IO_ID;?>/<?php echo $getOPDPatient->patient_no;?>"> Operation Theater</a></li>
                                    <li ><a href="<?php echo base_url()?>app/ipd/patientHistory/<?php echo $getOPDPatient->IO_ID;?>/<?php echo $getOPDPatient->patient_no;?>"> Patient History</a></li>
                                 	<li><a href="<?php echo base_url()?>app/ipd/laboratory/<?php echo $getOPDPatient->IO_ID;?>/<?php echo $getOPDPatient->patient_no;?>"> Paraclinical</a></li>
                                    <li><a href="<?php echo base_url()?>app/ipd/discharge_summary/<?php echo $getOPDPatient->IO_ID;?>/<?php echo $getOPDPatient->patient_no;?>"> Discharge Summary</a></li>
                                    <!--<li><a href="<?php echo base_url()?>app/opd/billing/<?php echo $getOPDPatient->IO_ID;?>/<?php echo $getOPDPatient->patient_no;?>"> Billing</a></li>-->
                                 </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                     
                     <div class="col-md-9">
                        <div class="box box-primary">
                            <div class="box-header">
                                <h3 class="box-title">IP Room Transfer</h3>
                            </div>
                            <div class="box-body">
                                <?php echo $message; ?>
                                <div class="well well-sm">
                                    <strong><?php echo $getOPDPatient->nStatus === 'Pending' ? 'Current bed:' : 'Last assigned bed:'; ?></strong>
                                    <?php echo html_escape('Rm '.(string) $getOPDPatient->room_name.' / Bed '.(string) $getOPDPatient->bed_name); ?>
                                    <?php if ($getOPDPatient->nStatus === 'Pending'): ?>
                                        <span class="label label-success">Checked In</span>
                                    <?php else: ?>
                                        <span class="label label-default"><?php echo html_escape((string) $getOPDPatient->nStatus); ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="form-group">
                                    <?php if ($canTransfer && !empty($transferBeds)): ?>
                                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#myModal"><i class="fa fa-exchange"></i> Transfer Patient</button>
                                    <?php elseif ($canTransfer): ?>
                                        <span class="text-muted">No available beds.</span>
                                    <?php endif; ?>
                                    <a href="<?php echo html_escape(base_url().'app/ipd_print/print_room_transfer/'.$getOPDPatient->IO_ID.'/'.$getOPDPatient->patient_no); ?>" class="btn btn-default" target="_blank" rel="noopener"><i class="fa fa-print"></i> Print</a>
                                    <a href="<?php echo html_escape(base_url().'app/ipd_print/pdf_room_transfer/'.$getOPDPatient->IO_ID.'/'.$getOPDPatient->patient_no); ?>" class="btn btn-success" target="_blank" rel="noopener"><i class="fa fa-print"></i> PDF</a>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-hover table-striped">
                                        <thead>
                                            <tr>
                                                <th>Date Transferred</th><th>Room Category</th><th>Floor</th>
                                                <th>Room Name</th><th>Bed No.</th><th>Reason</th><th>Prepared by</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($room_transfer as $entry): ?>
                                                <tr>
                                                    <td><?php echo html_escape(strtotime((string) $entry->dDateTime) === FALSE ? (string) $entry->dDateTime : date('M d, Y H:i:s', strtotime($entry->dDateTime))); ?></td>
                                                    <td><?php echo html_escape((string) $entry->category_name); ?></td>
                                                    <td><?php echo html_escape((string) $entry->floor_name); ?></td>
                                                    <td><?php echo html_escape((string) $entry->room_name); ?></td>
                                                    <td><?php echo html_escape((string) $entry->bed_name); ?></td>
                                                    <td><?php echo html_escape((string) $entry->reason); ?></td>
                                                    <td>
                                                        <?php $prepared = $this->general_model->getPreparedBy($entry->cPreparedBy); ?>
                                                        <?php echo html_escape(isset($prepared->cPreparedBy) ? (string) $prepared->cPreparedBy : (string) $entry->cPreparedBy); ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                            <?php if (empty($room_transfer)): ?>
                                                <tr><td colspan="7" class="text-muted text-center">No transfer history recorded.</td></tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <p class="help-block">Transfer history is preserved. To correct an assignment, transfer the patient to the correct available bed.</p>
                            </div>
                        </div>
                     </div>
                 </div>
                </section><!-- /.content -->
            </aside><!-- /.right-side -->
        </div><!-- ./wrapper -->
  
        
        <?php if ($canTransfer && !empty($transferBeds)): ?>
            <?php
                $transferCategories = array();
                $transferRooms = array();
                foreach ($transferBeds as $destination) {
                    $transferCategories[$destination->category_id] = $destination->category_name;
                    $transferRooms[$destination->room_master_id] = $destination;
                }
            ?>
            <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                <div class="modal-dialog" role="document">
                    <form method="post" action="<?php echo html_escape(base_url().'app/ipd/room_transfer'); ?>" onsubmit="return confirm('Transfer the patient to the selected bed now?');">
                        <?php echo $writeFields; ?>
                        <input type="hidden" name="opd_no" value="<?php echo html_escape((string) $getOPDPatient->IO_ID); ?>">
                        <input type="hidden" name="patient_no" value="<?php echo html_escape((string) $getOPDPatient->patient_no); ?>">
                        <input type="hidden" name="current_bed_id" value="<?php echo html_escape((string) $getOPDPatient->room_id); ?>">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
                                <h4 class="modal-title" id="myModalLabel">Transfer Patient</h4>
                            </div>
                            <div class="modal-body">
                                <p><strong>Current bed:</strong> <?php echo html_escape('Rm '.(string) $getOPDPatient->room_name.' / Bed '.(string) $getOPDPatient->bed_name); ?></p>
                                <div class="form-group">
                                    <label for="roomType">Room Category</label>
                                    <select name="roomType" id="roomType" class="form-control input-sm camcare-select" style="width:100%" required>
                                        <option value="">Select category</option>
                                        <?php foreach ($transferCategories as $id => $name): ?>
                                            <option value="<?php echo html_escape((string) $id); ?>"><?php echo html_escape((string) $name); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="room_name">Destination Room</label>
                                    <select name="room_name" id="room_name" class="form-control input-sm camcare-select" style="width:100%" required>
                                        <option value="">Select room</option>
                                        <?php foreach ($transferRooms as $destination): ?>
                                            <option value="<?php echo html_escape((string) $destination->room_master_id); ?>" data-category="<?php echo html_escape((string) $destination->category_id); ?>"><?php echo html_escape((string) $destination->room_name); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="bed_name">Destination Bed</label>
                                    <select name="bed_name" id="bed_name" class="form-control input-sm camcare-select" style="width:100%" required>
                                        <option value="">Select bed</option>
                                        <?php foreach ($transferBeds as $destination): ?>
                                            <option value="<?php echo html_escape((string) $destination->room_bed_id); ?>" data-room="<?php echo html_escape((string) $destination->room_master_id); ?>" data-category="<?php echo html_escape((string) $destination->category_id); ?>"><?php echo html_escape((string) $destination->bed_name); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="reason">Reason for Transfer</label>
                                    <textarea name="reason" id="reason" class="form-control input-sm" rows="3" required></textarea>
                                </div>
                                <p class="help-block">The transfer takes effect when you save. Cambodia server date and time will be recorded automatically.</p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary" name="btnSave" value="1">Save Transfer</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        <?php endif; ?>
        <script src="<?php echo base_url();?>public/js/jquery.min.js"></script>
        <script src="<?php echo base_url();?>public/js/bootstrap.min.js"></script>
        <script src="<?php echo base_url();?>public/js/AdminLTE/app.js"></script>
        <?php $this->load->view('include/camcare_select'); ?>
        <script>
            jQuery(function ($) {
                var category = $('#roomType'), room = $('#room_name'), bed = $('#bed_name');
                if (!category.length) return;
                var rooms = room.find('option').map(function () { return this.cloneNode(true); }).get();
                var beds = bed.find('option').map(function () { return this.cloneNode(true); }).get();
                function refill(select, items, predicate, enabled) {
                    select.empty();
                    items.forEach(function (option) {
                        if (!option.value || predicate(option)) select.append(option.cloneNode(true));
                    });
                    select.val('').prop('disabled', !enabled).trigger('change.select2');
                }
                function refreshRooms() {
                    refill(room, rooms, function (option) {
                        return category.val() && option.getAttribute('data-category') === category.val();
                    }, !!category.val());
                    refreshBeds();
                }
                function refreshBeds() {
                    refill(bed, beds, function (option) {
                        return room.val() && option.getAttribute('data-room') === room.val() &&
                            option.getAttribute('data-category') === category.val();
                    }, !!room.val());
                }
                category.on('change', refreshRooms);
                room.on('change', refreshBeds);
                refreshRooms();
            });
        </script>
    </body>
</html>
