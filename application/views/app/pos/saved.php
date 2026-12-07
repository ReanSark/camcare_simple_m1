<!DOCTYPE html>
<html>
    <head>
<head>

        <meta charset="UTF-8">
        <title>Hospital Management System</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">

 <meta content="Live Demo Hospital Management System,HMS is designed for medical practitioners and health-related institutions to assistant them in storing and keeping track of all correlated information such as patient medical records, admission/discharge reports, pharmaceutical management, billing and report generation and more. " name="description">
 <meta content="free live demo hms,free live demo hospital management system,live demo,demo,live,hospital management system live demo,hospital management system free source codes,source codes,php,mysql,codeigniter,mvc,php frameworks,hospital management system,hospital,management,system,solution,online demo,demo hospital management system,live demo,demo trial,trial,hospital solution,clinic management system,clinic solution,management system,system,online management system" name="keywords">
  <meta content="Jayson Sarino" name="author">

  <meta property="og:site_name" content="Hospital Management System Free Trial Demo">
  <meta property="og:title" content="Hospital Management System">
  <meta property="og:description" content="Live Demo Hospital Management System,HMS is designed for medical practitioners and health-related institutions to assistant them in storing and keeping track of all correlated information such as patient medical records, admission/discharge reports, pharmaceutical management, billing and report generation and more.">
  <meta property="og:type" content="website">
  <meta property="og:image" content="http://hms-demo.jaysonsarino.com/public/img/new/hms_logo.png"><!-- link to image for socio -->
  <meta property="og:url" content="http://hms-demo.jaysonsarino.com/">

        <link href="<?php echo base_url()?>public/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url();?>public/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url();?>public/css/ionicons.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url();?>public/css/AdminLTE.css" rel="stylesheet" type="text/css" />
        
        <link href="<?php echo base_url();?>public/css/datatables/dataTables.bootstrap.css" rel="stylesheet" type="text/css" />
        
            <!----------BOOTSTRAP DATEPICKER----------------------------->
    	<link rel="stylesheet" href="<?php echo base_url();?>public/datepicker/css/datepicker.css">
		<!---------------------------------------------------------->
        
        
        <!-- scrollbar -->
        <link rel="stylesheet" href="<?php echo base_url()?>public/scrollbar/jquery.mCustomScrollbar.css">
        <!-- Google CDN jQuery with fallback to local -->
		<script src="<?php echo base_url()?>public/scrollbar/jquery.min.js"></script>
		<script>window.jQuery || document.write('<script src="<?php echo base_url()?>public/scrollbar/js/minified/jquery-1.11.0.min.js"><\/script>')</script>
	
		<!-- custom scrollbar plugin -->
        <link rel="stylesheet" href="<?php echo base_url()?>public/scrollbar/style.css">
		<script src="<?php echo base_url()?>public/scrollbar/jquery.mCustomScrollbar.concat.min.js"></script>
	
		<script>
		(function($){
			$(window).load(function(){
				
				$("#content-1").mCustomScrollbar({
					autoHideScrollbar:true,
					theme:"rounded"
				});
				
			});
		})(jQuery);
	</script>
        <!-- scrollbar -->
        
        
        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
          <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
          <script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>
        <![endif]-->
    </head><div style="position:fixed; bottom: 0; right: 0; width: 67%; border: 2px solid #CCC; top:200px; z-index:1001; background-color: #FFF; display:none;" id="ad2">
    <span style="right: 0; position: fixed; cursor: pointer; z-index:1002" onclick="closeAd('ad2')" >CLOSE</span>
    <script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
<!-- Payroll Management System -->
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-3182624105910612"
     data-ad-slot="4635770289"
     data-ad-format="auto"></ins>
<script>
(adsbygoogle = window.adsbygoogle || []).push({});
</script>


<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
<!-- Hospital Management System -->
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-3182624105910612"
     data-ad-slot="3101991489"
     data-ad-format="auto"></ins>
<script>
(adsbygoogle = window.adsbygoogle || []).push({});
</script>


<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
<!-- Grading System -->
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-3182624105910612"
     data-ad-slot="6132191885"
     data-ad-format="auto"></ins>
<script>
(adsbygoogle = window.adsbygoogle || []).push({});
</script>

<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
<!-- HMS Website -->
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-3182624105910612"
     data-ad-slot="1562391480"
     data-ad-format="auto"></ins>
<script>
(adsbygoogle = window.adsbygoogle || []).push({});
</script>
</div>
    <body class="skin-blue">
        <!-- header logo: style can be found in header.less -->
        <?php require_once(APPPATH.'views/include/header.php');?>
        		<form method="post" action="<?php echo base_url()?>app/billing/update_invoice" onSubmit="return validate_form();">
        		
                <section class="content">
                 
                 <div class="row">
                 	<div class="col-md-3">
                    	<div class="box box-primary">
                            <div class="box-header">
                            </div>
                            
                            <div class="box-content"> 
                            	<div class="box-body table-responsive no-padding">
                                	 <table width="100%" cellpadding="3" cellspacing="3">
                                        <tr>
                                        	<td width="15%" valign="top" align="center">
                                            <?php
											if(!$patientDetials->picture){
												$picture = "avatar.png";	
											}else{
												$picture = $patientDetials->picture;
											}
											?>
												<img src="<?php echo base_url();?>public/patient_picture/<?php echo $picture;?>" class="img-rounded" width="86" height="81">
                                    		</td>
                                    		<td>
                                    			<table cellpadding="2" width="100%">
                                                <tr>
                                                	<td><strong>Patient No.</strong></td>
                                                    <td><?php echo $patientDetials->patient_no?></td>
                                                </tr>
                                                <tr>
                                                	<td><strong>IOP No.</strong></td>
                                                    <td><?php echo $patientDetials->IO_ID?></td>
                                                </tr>
                                                <tr>
                                                	<td colspan="2"><strong>Patient Name.</strong></td>
                                                </tr>
                                                <tr>
                                                	<td colspan="2"><?php echo $patientDetials->patient?></td>
                                                </tr>
                                                </table>
                                    		</td>
                                        </tr>
                                        </table>
                                        <input type="hidden" name="opd_no" id="opd_no" value="<?php echo $patientDetials->IO_ID?>">
                						<input type="hidden" name="patient_no" id="patient_no" value="<?php echo $patientDetials->patient_no?>">
                                </div>	
                            </div>
                            <div class="box-footer">
                            <script>
                                                function setTitle(val){
													if(val == "cash"){
														document.getElementById("credit").style.display = "none";
														document.getElementById("insurance").style.display = "none";
														document.getElementById("totalAmount").style.display = "inline";
														document.getElementById("amountPaid").style.display = "inline";
														document.getElementById("change").style.display = "inline";	
													}else if(val == "credit"){
														document.getElementById("credit").style.display = "inline";
														document.getElementById("insurance").style.display = "none";	
														document.getElementById("totalAmount").style.display = "none";
														document.getElementById("amountPaid").style.display = "none";
														document.getElementById("change").style.display = "none";	
													}else if(val == "insurance"){
														document.getElementById("credit").style.display = "none";
														document.getElementById("insurance").style.display = "inline";	
														document.getElementById("totalAmount").style.display = "none";
														document.getElementById("amountPaid").style.display = "none";
														document.getElementById("change").style.display = "none";	
													}
												}
                                                </script>
<div class="form-group">
                                	<label for="exampleInputEmail1">Date</label>
                                     <input type="text" value="<?php echo $headerInv->dDate;?>" readonly name="dDate22222" id="dDate22222" class="form-control input-sm">
                                </div>
                                <div class="form-group">
                                	<label for="exampleInputEmail1">Invoice No.</label>
                                     <input type="text" value="<?php echo $headerInv->invoice_no;?>" readonly name="invoiceno" id="invoiceno" class="form-control input-sm">
                                </div>
                                
                                
                                
                                <div class="form-group">
                                	<label for="exampleInputEmail1">Total Items</label>
                                     <input type="text" readonly name="hdnrowcnt" id="hdnrowcnt" value="<?php echo $headerInv->total_purchased;?>" class="form-control input-sm">
                                </div>
                                
                                <div class="form-group">
                                	<label for="exampleInputEmail1">Sub Total</label>
                                     <input type="text" readonly name="nGross" id="nGross" placeholder="0.00" value="<?php echo $headerInv->sub_total;?>" class="form-control input-sm">
                                </div>
                                
                                <script>
                                function validate_discount(val){
                                    var percent = Number(val);
                                    if (val === "" || !isFinite(percent) || percent < 0 || percent > 100) {
                                        document.getElementById("discount_percent").value = "0";
                                    }
                                    getGross();
                                }
                                </script>
                                
                                <div class="form-group">
                                    <label>Invoice Discount (%)</label>
                                    <input type="text" name="discount_percent" id="discount_percent" value="<?php echo isset($headerInv->discount_percent) ? $headerInv->discount_percent : 0;?>" onkeyup="validate_discount(this.value)" class="form-control input-sm" onkeypress="return isNumberKey(event)" <?php echo ($OR_number != "-") ? 'readonly="readonly"' : ''; ?>>
                                </div>
                                <div class="form-group">
                                    <label>Discount Amount (USD)</label>
                                    <input type="text" readonly name="discount_amount" id="discount_amount" value="<?php echo number_format((float)$headerInv->discount, 2, '.', '');?>" class="form-control input-sm">
                                </div>
                                
                                <div class="form-group">
                                	<label for="exampleInputEmail1">TOTAL AMOUNT</label>
                                     <input type="text" value="<?php echo $headerInv->total_amount;?>" readonly name="total_amount" id="total_amount" class="form-control input-sm">
                                </div>
                                
                                <div class="form-group">
                                	<label for="exampleInputEmail1">Reason for Discount</label>
                                    <select name="reason_dicount" id="reason_dicount" class="form-control input-sm" <?php echo ($OR_number != "-") ? 'disabled="disabled"' : ''; ?>>
                                    	<option value="">- Reason for Discount -</option>
                                        <?php foreach($reason_dicount as $reason_dicount){?>
                                        <option value="<?php echo $reason_dicount->param_id?>" <?php if($headerInv->reason_discount == $reason_dicount->param_id){ echo "selected";}?>><?php echo $reason_dicount->cValue?></option>
                                        <?php }?>
                                    </select>
                                </div>
                                                
                                <div class="form-group">
                                	<label for="exampleInputEmail1">Remarks</label>
                                	<textarea placeholder="Remarks" class="form-control input-sm" name="remarks" id="remarks" rows="3" <?php echo ($OR_number != "-") ? 'readonly="readonly"' : ''; ?>><?php echo $headerInv->remarks;?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-9">
                    	<div class="nav-tabs-custom">
                        	<ul class="nav nav-tabs">
                               	<li class="active"><a href="#tab_1" data-toggle="tab"><strong>Billing List</strong></a></li>
                            	<!--<li><a href="#tab_2" data-toggle="tab">Header Details</a></li>-->
                            </ul>
                            <div class="tab-content">
                            	<div class="tab-pane active" id="tab_1">
                                <?php echo $message;?>
                                 <div class="alt2" dir="ltr" style="
											margin: 0px;
											padding: 0px;
											border: 0px solid #919b9c;
											width: 100%;
											height: 390px;
											text-align: left;
											overflow: auto">
                               <table id="myTable" width="100%" cellpadding="2" cellspacing="2">
                                <thead>
                                	<tr style="border-bottom:1px #999 solid; border-collapse:collapse">
                                    	<th width="3%">No.</th>
                                        <th width="42%">Particular Name</th>
                                        <th width="7%">Qty</th>
                                        <th width="9%">Rate</th>
                                        <th width="9%">Discount (%)</th>
                                        <th width="10%">Amount</th>
                                        <th width="22%">Note</th>
                                        <th width="3%"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                            	<?php 
												$num = 0;
												foreach($detailsInv as $detailsInv){
												$num = $num + 1;
												?>
                                            	<tr>
                                                	<td><input type="hidden" name="isPackage<?php echo $num;?>" id="isPackage<?php echo $num;?>" value="<?php echo $detailsInv->isPackage?>"><input type="hidden" name="item_type<?php echo $num;?>" id="item_type<?php echo $num;?>" value="<?php echo html_escape($detailsInv->item_type);?>"><input type="hidden" name="item_id<?php echo $num;?>" id="item_id<?php echo $num;?>" value="<?php echo (int)$detailsInv->item_id;?>"><input type="text" size="7" style="width:98%; background-color:#F9F9f9; border:1px solid #ccc; text-align:right" name="id<?php echo $num;?>" id="id<?php echo $num;?>" value="<?php echo $num;?>. " readonly="true"></td>
                                                    <td><input type="text" size="7" style="width:98%; background-color:#F9F9f9; border:1px solid #ccc;" name="bill_name<?php echo $num;?>" id="bill_name<?php echo $num;?>" value="<?php echo $detailsInv->bill_name?>" readonly="true"></td>
                                                    <td><input type="text" size="7" style="width:98%; text-align:right" name="qty<?php echo $num;?>" id="qty<?php echo $num;?>" class="<?php echo $num;?>" value="<?php echo $detailsInv->qty?>" onBlur="return validate_input(this.className,'qty')" onkeyup="validate_gross(this.className,'qty')" onkeypress="return isNumberKey(event)" <?php echo ($OR_number != "-") ? 'readonly="readonly"' : ''; ?> ></td>
                                                    <?php $manualRateAllowed = ($detailsInv->item_type === 'particular' && in_array((int)$detailsInv->item_group_id, array(4, 10), true)); ?>
                                                    <td><input type="text" size="7" style="width:98%; text-align:right" name="rate<?php echo $num;?>" id="rate<?php echo $num;?>" class="<?php echo $num;?>" value="<?php echo html_escape($detailsInv->rate); ?>" onkeyup="validate_rate(<?php echo $num;?>)" onblur="validate_rate(<?php echo $num;?>)" onkeypress="return isNumberKey(event)" <?php echo (!$manualRateAllowed || $OR_number != '-') ? 'readonly="readonly"' : ''; ?>></td>
                                                    <td><input type="text" size="7" style="width:98%; text-align:right" name="discount_percent<?php echo $num;?>" id="discount_percent<?php echo $num;?>" value="<?php echo isset($detailsInv->discount_percent) ? $detailsInv->discount_percent : 0;?>" onkeyup="validate_item_discount(<?php echo $num;?>)" onkeypress="return isNumberKey(event)" <?php echo ($OR_number != "-") ? 'readonly="readonly"' : ''; ?>></td>
                                                    <td><input type="text" size="7" style="width:98%; background-color:#F9F9f9; border:1px solid #ccc; text-align:right" name="amount<?php echo $num;?>" id="amount<?php echo $num;?>" value="<?php echo $detailsInv->amount?>" readonly="true"></td>
                                                    <td><input type="text" size="7" style="width:98%;" name="note<?php echo $num;?>" id="note<?php echo $num;?>" value="<?php echo $detailsInv->note?>" <?php echo ($OR_number != "-") ? 'readonly="readonly"' : ''; ?>></td>
                                                    <td><?php if ($OR_number == "-") { ?><img src="<?php echo base_url()?>public/img/b_drop.png" onclick="deleteRow(this)" style="cursor:pointer;"><?php } ?></td>
                                                </tr>
                                                <?php }?>
                                    		</tbody>
                                </table>
                                
                               
                                </div>
                                </div>
                               <!-- <div class="tab-pane" id="tab_2">
                                aaa
                                </div>-->
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-9">
                    	<div class="box box-primary">
                        	<div class="box-body">
                            	<a class="btn btn-app" href="<?php echo base_url()?>app/pos/saved/<?php echo $patientDetials->IO_ID?>/<?php echo $patientDetials->patient_no?>/<?php echo $headerInv->invoice_no;?>"><i class="fa fa-refresh"></i> Refresh</a>
                                <a class="btn btn-app" href="<?php echo base_url()?>app/pos/"><i class="fa fa-file-o"></i> New Invoice</a>
                                <?php if($OR_number != "-" && !empty($paymentReceipt)){ ?>
                                    <span class="label label-success" style="font-size:14px; padding:8px 12px; display:inline-block; margin:10px 8px;">PAID</span>
                                    <span style="display:inline-block; margin:10px 8px;">Paid on: <?php echo html_escape(date('d/m/Y H:i', strtotime($paymentReceipt->dDate))); ?></span>
                                <?php } ?>
                                <?php if($OR_number == "-"){?>
                                	<a class="btn btn-app" data-toggle="modal" data-target="#myModal"><i class="fa fa-plus"></i> Add Item</a>
                                    <a href="#" class="btn btn-app" onClick="return getPatientMedication()"><i class="fa fa-hand-o-down"></i> 1-Click Billed</a>
                                	<button type="submit" class="btn btn-app"><i class="fa fa-save"></i> Save</button>
                                	<a class="btn btn-app" data-toggle="modal" data-target="#paymentModal"><i class="fa fa-credit-card"></i> Payment</a>
                                <?php } ?>
                                <a class="btn btn-app" href="<?php echo base_url()?>app/opd/printInv/<?php echo $getOPDPatient->IO_ID?>/<?php echo $patientInfo->patient_no?>/<?php echo $headerInv->invoice_no?>" target="_blank"><i class="fa fa-print"></i> Print Invoice</a>
                            
                            	
                                
                            </div>
                        </div>
                    </div>
                 </div>
                 
                 
                </section><!-- /.content -->
         		</form>
  
        
         <script src="<?php echo base_url();?>public/js/jquery.min.js"></script>
         <script src="<?php echo base_url();?>public/js/bootstrap.min.js" type="text/javascript"></script>     
        <script src="<?php echo base_url();?>public/js/AdminLTE/app.js" type="text/javascript"></script>
        
         <!-- BDAY -->
         <script src="<?php echo base_url();?>public/datepicker/js/jquery-1.9.1.min.js"></script>
        <script src="<?php echo base_url();?>public/datepicker/js/bootstrap-datepicker.js"></script>
        <script type="text/javascript">
            // When the document is ready
            $(document).ready(function () {
                
                $('#cFrom').datepicker({
                    //format: "dd/mm/yyyy"
					format: "yyyy-mm-dd"
                });  
				
				$('#cTo').datepicker({
                    //format: "dd/mm/yyyy"
					format: "yyyy-mm-dd"
                });  
            
            });
        </script>
        <!-- END BDAY -->
        
        
        
        
        
        
        
        
        				<!-- / patientListModal modal -->   
        					<div class="modal fade" id="patientListModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                            <h4 class="modal-title" id="myModalLabel">Search Patient</h4>
                                        </div>
                                        <div class="modal-body">
                                        			
<script language="javascript">
function addPatient(){
	var patient;
	patient = document.getElementById("patient").value;
	
if (window.XMLHttpRequest)
  {
  xmlhttp2=new XMLHttpRequest();
  }
else
  {// code for IE6, IE5
  xmlhttp2=new ActiveXObject("Microsoft.XMLHTTP");
  }
xmlhttp2.onreadystatechange=function()
  {
  if (xmlhttp2.readyState==4 && xmlhttp2.status==200)
    {
	
    document.getElementById("patientDetials").innerHTML=xmlhttp2.responseText;
    }
  }
  var supp;

xmlhttp2.open("GET","<?php echo base_url();?>app/pos/patientDetials/"+patient,true);
xmlhttp2.send();

$('#patientListModal').modal('hide');
						return true;	
}


function getPatientList()
{
	
	var cFrom,cTo;
	cFrom = document.getElementById("cFrom").value;
	cTo = document.getElementById("cTo").value;
	
	
if (window.XMLHttpRequest)
  {
  xmlhttp=new XMLHttpRequest();
  }
else
  {// code for IE6, IE5
  xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
  }
xmlhttp.onreadystatechange=function()
  {
  if (xmlhttp.readyState==4 && xmlhttp.status==200)
    {
	
    document.getElementById("showPatients").innerHTML=xmlhttp.responseText;
    }
  }
  var supp;

xmlhttp.open("GET","<?php echo base_url();?>app/pos/showPatients/"+cFrom+"/"+cTo,true);
xmlhttp.send();

}
</script>   
                                                    
                                        		<div class="form-group">
                                            		<label for="exampleInputEmail1">From Date Visit</label>
                                            		<input onMouseMove="getPatientList()" class="form-control input-sm" name="cFrom" id="cFrom" type="text" placeholder="From Date Visit" readonly required>
                                        		</div>
                                                
                                                <div class="form-group">
                                            		<label for="exampleInputEmail1">To Date Visit</label>
                                            		<input onMouseMove="getPatientList()" class="form-control input-sm" name="cTo" id="cTo" type="text" placeholder="From Date Visit" readonly required>
                                        		</div>
                                                
                                                 <div class="form-group">
                                                 		<label for="exampleInputEmail1">Patient List</label>
                                            		 	<span id="showPatients">
                        								<select name="patient" id="patient" class="form-control input-sm" required>
                        									<option value="">- Patient List -</option>
                        								</select>
                                            			</span>
                                        		</div>
                                                
                                               
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                            <button type="button" class="btn btn-primary" onClick="return addPatient()">Proceed</button>
                                        </div>
                                       
                                    </div>
                                    <!-- /.modal-content -->
                                </div>
                                <!-- /.modal-dialog -->
                            </div>
                           
                            <!-- / payment modal -->   
        						
        					<!-- / payment modal -->   
                            <script language="javascript">
                            function validate_payment(){
                                var amountPaid = document.getElementById("amountPaid").value;
                                var totalAmount = document.getElementById("totalAmount").value;
                                if (amountPaid === "" || isNaN(Number(amountPaid)) || Number(amountPaid) <= 0) {
                                    alert('Enter a valid Amount Paid.');
                                    return false;
                                }
                                if (Number(amountPaid) < Number(totalAmount)) {
                                    alert('Invalid Input!\\nAmount Paid must be greater than or equal to Total Amount.');
                                    return false;
                                }
                                if (document.getElementById("paymentType").value === "other" && document.getElementById("otherPaymentMethod").value.trim() === "") {
                                    alert('Please describe the other payment method.');
                                    return false;
                                }
                                return confirm('Are you sure you want to save?');
                            }
                            </script>
                            <form method="post" action="<?php echo base_url()?>app/pos/save_payment" onSubmit="return validate_payment()">
        					<input type="hidden" name="opd_no" id="opd_no" value="<?php echo $patientDetials->IO_ID?>">
                			<input type="hidden" name="patient_no" id="patient_no" value="<?php echo $patientDetials->patient_no?>">
                            <input type="hidden" value="<?php echo $headerInv->invoice_no;?>" readonly name="invoiceno" id="invoiceno" class="form-control input-sm">
                            <input type="hidden" name="hasOR" id="hasOR" value="<?php echo $hasOR?>">
                            <div class="modal fade" id="paymentModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                            <h4 class="modal-title" id="myModalLabel">Payment</h4>
                                        </div>
                                        <div class="modal-body">
                                        
                                        		<div class="form-group">
                                            <label for="paymentType">Mode of Payment</label>
                                            <select name="paymentType" id="paymentType" class="form-control input-sm" onChange="toggleOtherPaymentMethod()" required>
                                                <option value="cash">Cash</option>
                                                <option value="bank_transfer">Bank Transfer</option>
                                                <option value="khqr">QR Payment (KHQR)</option>
                                                <option value="card">Credit/Debit Card</option>
                                                <option value="other">Other</option>
                                            </select>
                                        </div>
                                        <div class="form-group" id="otherPaymentMethodGroup" style="display:none;">
                                            <label for="otherPaymentMethod">Specify Other Payment Method</label>
                                            <input type="text" name="otherPaymentMethod" id="otherPaymentMethod" maxlength="100" class="form-control input-sm" placeholder="Enter payment method">
                                        </div>
                                                
                                                <script language="javascript">
                                                function toggleOtherPaymentMethod(){
                                                    var isOther = document.getElementById("paymentType").value === "other";
                                                    var otherGroup = document.getElementById("otherPaymentMethodGroup");
                                                    var otherInput = document.getElementById("otherPaymentMethod");
                                                    otherGroup.style.display = isOther ? "block" : "none";
                                                    otherInput.required = isOther;
                                                    if (!isOther) otherInput.value = "";
                                                }
                                                function updatePaymentCurrency(){
                                                    var currency = document.getElementById("paymentCurrency").value;
                                                    var isKhr = currency === "KHR";
                                                    document.getElementById("exchangeRateGroup").style.display = isKhr ? "block" : "none";
                                                    document.getElementById("exchangeRate").required = isKhr;
                                                    document.getElementById("paymentAmountLabel").innerHTML = "Amount Received (" + currency + ")";
                                                    document.getElementById("paymentChangeLabel").innerHTML = "Change (" + currency + ")";
                                                    document.getElementById("paymentDueCurrency").innerHTML = currency;
                                                    compute();
                                                }
                                                function compute(){
                                                    var currency = document.getElementById("paymentCurrency").value;
                                                    var dueUsd = Number(document.getElementById("totalAmount").value || 0);
                                                    var rate = Number(document.getElementById("exchangeRate").value || 0);
                                                    var paid = Number(document.getElementById("amountPaid").value || 0);
                                                    var due = currency === "KHR" ? Math.round((dueUsd * rate) / 100) * 100 : dueUsd;
                                                    document.getElementById("paymentDue").value = currency === "KHR" ? due.toFixed(0) : due.toFixed(2);
                                                    document.getElementById("change").value = Math.max(0, paid - due).toFixed(currency === "KHR" ? 0 : 2);
                                                }
                                                </script>
                                                
                                                <div class="form-group">
                                                    <label for="paymentCurrency">Payment Currency</label>
                                                    <select name="paymentCurrency" id="paymentCurrency" class="form-control input-sm" onchange="updatePaymentCurrency()" required>
                                                        <option value="USD">USD</option>
                                                        <option value="KHR">KHR</option>
                                                    </select>
                                                </div>
                                                <div class="form-group" id="exchangeRateGroup" style="display:none;">
                                                    <label for="exchangeRate">Exchange Rate (KHR per 1 USD)</label>
                                                    <input type="text" name="exchangeRate" id="exchangeRate" value="4100" onkeyup="compute()" onkeypress="return isNumberKey(event)" class="form-control input-sm">
                                                </div>
                                                <div class="form-group" id="lbltotalAmount">
                                                    <label>Invoice Total (USD)</label>
                                                    <input type="text" value="<?php echo $headerInv->total_amount;?>" readonly name="totalAmount" id="totalAmount" class="form-control input-sm">
                                                </div>
                                                <div class="form-group">
                                                    <label>Amount Due (<span id="paymentDueCurrency">USD</span>)</label>
                                                    <input type="text" value="<?php echo number_format((float)$headerInv->total_amount, 2, '.', '');?>" readonly id="paymentDue" class="form-control input-sm">
                                                </div>
                                                <div class="form-group" id="lblchange">
                                                    <label id="paymentChangeLabel" for="change">Change (USD)</label>
                                                    <input type="text" placeholder="0.00" name="change" readonly id="change" class="form-control input-sm">
                                                </div>
                                                <div class="form-group" id="lblamountPaid">
                                                    <label id="paymentAmountLabel" for="amountPaid">Amount Received (USD)</label>
                                                    <input type="text" style="font-size:24px;height:auto;" onkeyup="compute()" onkeypress="return isNumberKey(event)" placeholder="0.00" name="amountPaid" id="amountPaid" class="form-control input-sm" required>
                                                </div>
                                                <div class="form-group" id="credit" style=" display:none;">
                                            		<label for="exampleInputEmail1">Credit Card No.</label>
                                            		 <input type="text" placeholder="Credit Card No." name="creditCardNo" id="creditCardNo" class="form-control input-sm">
                                        		</div>
                                                
                                                <div class="form-group" id="insurance" style=" display:none;">
                                            		<label for="exampleInputEmail1">Insurance Company</label>
                                            		<select name="insurance_company" id="insurance_company" class="form-control input-sm">
                                                    	<option value="">- Insurance Company -</option>
                                                        <?php foreach($insurance_company as $insurance_company){?>
                                                        <option value="<?php echo $insurance_company->in_com_id;?>"><?php echo $insurance_company->company_name;?></option>
                                                        <?php }?>
                                                    </select>
                                        		</div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary">Save</button>
                                        </div>
                                       
                                    </div>
                                    <!-- /.modal-content -->
                                </div>
                                <!-- /.modal-dialog -->
                            </div>
                           </form>
                            <!-- / payment modal -->   
        
        
        
        
        
        
         <!-- Modal -->
                           
                          
                            <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                            <h4 class="modal-title" id="myModalLabel">Add Item</h4>
                                        </div>

<script language="javascript">
function showDrugList(category_id)
{
if (window.XMLHttpRequest)
  {
  xmlhttp3=new XMLHttpRequest();
  }
else
  {// code for IE6, IE5
  xmlhttp3=new ActiveXObject("Microsoft.XMLHTTP");
  }
xmlhttp3.onreadystatechange=function()
  {
  if (xmlhttp3.readyState==4 && xmlhttp3.status==200)
    {
	
    document.getElementById("showDrugListItem").innerHTML=xmlhttp3.responseText;
    }
  }
  var supp;
xmlhttp3.open("GET","<?php echo base_url();?>app/billing/drug_list/"+category_id,true);
xmlhttp3.send();

}

function showDrugName(category_id)
{
if (window.XMLHttpRequest)
  {
  xmlhttp=new XMLHttpRequest();
  }
else
  {// code for IE6, IE5
  xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
  }
xmlhttp.onreadystatechange=function()
  {
  if (xmlhttp.readyState==4 && xmlhttp.status==200)
    {
	
    document.getElementById("showCategories").innerHTML=xmlhttp.responseText;
    }
  }
  var supp;

xmlhttp.open("GET","<?php echo base_url();?>app/billing/getItem/"+category_id,true);
xmlhttp.send();

}

function getDrugRate(category_id)
{
if (window.XMLHttpRequest)
  {
  xmlhttp5=new XMLHttpRequest();
  }
else
  {// code for IE6, IE5
  xmlhttp5=new ActiveXObject("Microsoft.XMLHTTP");
  }
xmlhttp5.onreadystatechange=function()
  {
  if (xmlhttp5.readyState==4 && xmlhttp5.status==200)
    {
	
    document.getElementById("showDrugRate").innerHTML=xmlhttp5.responseText;
    }
  }

xmlhttp5.open("GET","<?php echo base_url();?>app/billing/getDrugRate/"+category_id,true);
xmlhttp5.send();

}


function showDrugName(category_id)
{
if (window.XMLHttpRequest)
  {
  xmlhttp=new XMLHttpRequest();
  }
else
  {// code for IE6, IE5
  xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
  }
xmlhttp.onreadystatechange=function()
  {
  if (xmlhttp.readyState==4 && xmlhttp.status==200)
    {
	
    document.getElementById("showCategories").innerHTML=xmlhttp.responseText;
    }
  }
  var supp;

xmlhttp.open("GET","<?php echo base_url();?>app/billing/getItem/"+category_id,true);
xmlhttp.send();

}

function getItemRate(category_id)
{
if (window.XMLHttpRequest)
  {
  xmlhttp2=new XMLHttpRequest();
  }
else
  {// code for IE6, IE5
  xmlhttp2=new ActiveXObject("Microsoft.XMLHTTP");
  }
xmlhttp2.onreadystatechange=function()
  {
  if (xmlhttp2.readyState==4 && xmlhttp2.status==200)
    {
	
    document.getElementById("showRate").innerHTML=xmlhttp2.responseText;
    }
  }

xmlhttp2.open("GET","<?php echo base_url();?>app/billing/getRate/"+category_id,true);
xmlhttp2.send();

}

											function showBills(val){
													if(val == "particular"){
														document.getElementById("particular").style.display = "inline";
														document.getElementById("particular_item").style.display = "inline";
														document.getElementById("category").style.display = "inline";
														document.getElementById("showCategories").style.display = "inline";
														document.getElementById("showRate").style.display = "inline";
														document.getElementById("medicine").style.display = "none";
														document.getElementById("drug_name").style.display = "none";
														document.getElementById("medicine_cat").style.display = "none";
														document.getElementById("showDrugListItem").style.display = "none";
														document.getElementById("showDrugRate").style.display = "none";
														document.getElementById("buttonMedication").style.display = "none";
													}else if(val == "medicine"){
														document.getElementById("particular").style.display = "none";
														document.getElementById("particular_item").style.display = "none";
														document.getElementById("category").style.display = "none";
														document.getElementById("showCategories").style.display = "none";
														document.getElementById("showRate").style.display = "none";
														document.getElementById("medicine").style.display = "inline";
														document.getElementById("drug_name").style.display = "inline";
														document.getElementById("medicine_cat").style.display = "inline";
														document.getElementById("showDrugListItem").style.display = "inline";
														document.getElementById("showDrugRate").style.display = "inline";
														document.getElementById("buttonMedication").style.display = "inline";
													}
												}


</script>
                                        <div class="modal-body">
                                        <table class="table table-hover">
                                        <tbody>
                                        <tr>
                                        	<td>Type</td>
                                        	<td>
                                            <select name="bill_category" onChange="showBills(this.value);" id="bill_category" class="form-control input-sm" style="width: 250px;">
                                            	<option value="particular">Particular Bills</option>
                                                <option value="medicine">Medicine Bills</option>
                                            </select>	
                                            </td>
                                        </tr>
                                        <tr>
                                        	<td>
                                            <span id="particular">Particular Category</span>
                                            <span id="medicine" style="display: none">Medicine Category</span>
                                            </td>
                                            <td>
                                            				<select name="category" onChange="showDrugName(this.value);" id="category" class="form-control input-sm" style="width: 250px;" required>
                                                            	<option value="">- Particular Category -</option>
																<?php 
																foreach($particular_cat as $particular_cat){?>
                                                            	<option value="<?php echo $particular_cat->group_id;?>"><?php echo $particular_cat->group_name;?></option>
                                                                <?php }?>
                                                            </select>
                                                            
                                                            <select name="medicine_cat" onChange="showDrugList(this.value);" id="medicine_cat" class="form-control input-sm" style="width: 250px; display: none;" required>
                                                            	<option value="">- Medicine Category -</option>
																<?php 
																foreach($medicine_cat as $medicine_cat){?>
                                                            	<option value="<?php echo $medicine_cat->cat_id;?>"><?php echo $medicine_cat->med_category_name;?></option>
                                                                <?php }?>
                                                            </select>
                                            </td>
                                        </tr>
                                        <tr>
                                        	<td>
                                            <span id="particular_item">Particular Item</span>
                                            <span id="drug_name" style="display: none">Drug Name</span>
                                            </td>
                                            <td>
                                            <span id="showCategories">
                        					<select name="item" id="item" class="form-control input-sm" style="width: 250px;" required>
                        						<option value="">- Particular Item -</option>
                        					</select>
                                            </span>
                                            
                                            <span id="showDrugListItem" style="display: none;">
                        					<select name="item2" id="item2" class="form-control input-sm" style="width: 250px;" required>
                        						<option value="">- Drug Name List -</option>
                        					</select>
                                            </span>
                                            </td>
                                        </tr>
                                        <tr>
                                        	<td>Qty</td>
                                            <td><input type="text" onkeypress="return isNumberKey(event)" name="qty" id="qty" value="1" placeholder="Qty" class="form-control input-sm" style="width: 250px;" required></td>
                                        </tr>
                                        <tr>
                                        	<td>Rate</td>
                                            <td>
                                            <label id="showRate">
                                            <input type="text" onkeypress="return isNumberKey(event)" name="rate" id="rate" placeholder="rate" class="form-control input-sm" style="width: 250px;" required>
                                            </label>
                                            
                                            <label id="showDrugRate" style="display:none">
                                            <input type="text" onkeypress="return isNumberKey(event)" name="drugrate" id="drugrate" placeholder="rate" class="form-control input-sm" style="width: 250px;" required>
                                            </label>
                                            </td>
                                        </tr>
                                        <tr>
                                        	<td>Note</td>
                                            <td><textarea name="note" id="note" placeholder="note" class="form-control input-sm" style="width: 250px;"></textarea></td>
                                        </tr>
                                        <script language="javascript">
                                        function getPatientMedication(){
											if(!confirm('Are you sure you want to get the Bills?')){
												return false;
											}else{
												
												var patientNo,iopNo;
												patientNo = document.getElementById("patient_no").value;
												iopNo = document.getElementById("opd_no").value;
											
												var left = (screen.width/2)-(500/2);
    											var top = (screen.height/2)-(400/2);
												var sFeatures="dialogHeight: 420px;  dialogWidth: 600px; dialogTop: " + top + "px; dialogLeft: " + left + "px;";
		
												window.showModalDialog("<?php echo base_url()?>app/pos/getPatientMedication/"+patientNo+"/"+iopNo, sFeatures);
												return true;
											}
										}
                                        </script>
                                        </tbody>
                                        </table>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                            <button type="button" class="btn btn-primary" onClick="return addItem()">Add</button>
                                        </div>
                                       
                                    </div>
                                    <!-- /.modal-content -->
                                </div>
                                <!-- /.modal-dialog -->
                            </div>
                           
                            <!-- /.modal -->   
        			<script language="javascript">
					function isNumberKey(evt)
       				{
          				var charCode = (evt.which) ? evt.which : event.keyCode;
         				 if (charCode != 46 && charCode > 31 
            				&& (charCode < 48 || charCode > 57))
             				return false;

          				return true;
       				}
	   
                    function addItem(){
                        var billCategory = document.getElementById("bill_category").value;
                        var qty = document.getElementById("qty").value.trim();
                        var note = document.getElementById("note").value;
                        var itemSelect, itemId, itemType, particular, rate, rateInput, itemGroupId = 0;

                        if (!/^\d+$/.test(qty) || parseInt(qty, 10) < 1) {
                            alert("Please enter a positive whole-number quantity.");
                            return false;
                        }

                        if (billCategory === "particular") {
                            itemSelect = document.querySelector('#showCategories select');
                            rateInput = document.querySelector('#showRate input');
                            itemType = "particular";
                        } else if (billCategory === "medicine") {
                            itemSelect = document.querySelector('#showDrugListItem select');
                            rateInput = document.querySelector('#showDrugRate input');
                            itemType = "medicine";
                        } else {
                            alert("Please select a valid item type.");
                            return false;
                        }

                        itemId = itemSelect ? itemSelect.value : "";
                        var groupInput = billCategory === "particular" ? document.querySelector('#showRate input[name="item_group_id"]') : null;
                        itemGroupId = groupInput ? groupInput.value : 0;
                        if (!itemId || !rateInput || rateInput.value.trim() === "") {
                            alert("Please select an item and wait for its catalogue price to load.");
                            return false;
                        }

                        // AJAX-loaded item views provide the authoritative display name
                        // in a hidden input. Fall back to the selected option text.
                        var nameInput = billCategory === "particular"
                            ? document.querySelector('#showCategories input[name="bill_name"]')
                            : document.querySelector('#showDrugListItem input[name="drug_name_a"]');
                        particular = nameInput && nameInput.value
                            ? nameInput.value
                            : itemSelect.options[itemSelect.selectedIndex].text;
                        rate = parseFloat(rateInput.value);

                        if (!particular || !isFinite(rate) || rate < 0) {
                            alert("Unable to read the selected item's name or catalogue price. Please select it again.");
                            return false;
                        }

                        var tbl = document.getElementById('myTable');
                        var lastRow = parseInt(document.getElementById("hdnrowcnt").value, 10) + 1;
                        var amount = (parseInt(qty, 10) * rate).toFixed(2);
                        var row = tbl.insertRow(-1);
                        var b = row.insertCell(0);
                        var c = row.insertCell(1);
                        var d = row.insertCell(2);
                        var e = row.insertCell(3);
                        var f = row.insertCell(4);
                        var g = row.insertCell(5);
                        var h = row.insertCell(6);
                        var j = row.insertCell(7);

                        b.innerHTML = "<input type=\"hidden\" name=\"isPackage" + lastRow + "\" id=\"isPackage" + lastRow + "\" value=\"0\"><input type=\"hidden\" name=\"item_type" + lastRow + "\" id=\"item_type" + lastRow + "\" value=\"" + itemType + "\"><input type=\"hidden\" name=\"item_id" + lastRow + "\" id=\"item_id" + lastRow + "\" value=\"" + itemId + "\"><input type=\"text\" size=\"7\" style=\"width:98%; background-color:#F9F9f9; border:1px solid #ccc; text-align:right\" name=\"id" + lastRow + "\" id=\"id" + lastRow + "\" value=\"" + lastRow + ". \" readonly=\"true\">";
                        c.innerHTML = "<input type=\"text\" size=\"7\" style=\"width:98%; background-color:#F9F9f9; border:1px solid #ccc;\" name=\"bill_name" + lastRow + "\" id=\"bill_name" + lastRow + "\" value=\"\" readonly=\"true\">";
                        c.firstChild.value = particular;
                        d.innerHTML = "<input type=\"text\" size=\"7\" style=\"width:98%; text-align:right\" name=\"qty" + lastRow + "\" id=\"qty" + lastRow + "\" class=\"" + lastRow + "\" value=\"" + qty + "\" onBlur=\"return validate_input(this.className,'qty')\" onkeyup=\"validate_gross(this.className,'qty')\" onkeypress=\"return isNumberKey(event)\">";
                        var allowManualRate = itemType === "particular" && (itemGroupId === "4" || itemGroupId === "10");
                        e.innerHTML = "<input type=\"text\" size=\"7\" style=\"width:98%; text-align:right\" name=\"rate" + lastRow + "\" id=\"rate" + lastRow + "\" class=\"" + lastRow + "\" value=\"" + rate.toFixed(2) + "\" onkeyup=\"validate_rate(" + lastRow + ")\" onblur=\"validate_rate(" + lastRow + ")\" onkeypress=\"return isNumberKey(event)\" " + (allowManualRate ? "" : "readonly=\"readonly\"") + ">";
                        f.innerHTML = "<input type=\"text\" style=\"width:98%;text-align:right\" name=\"discount_percent" + lastRow + "\" id=\"discount_percent" + lastRow + "\" value=\"0\" onkeyup=\"validate_item_discount(" + lastRow + ")\" onkeypress=\"return isNumberKey(event)\">";
                        g.innerHTML = "<input type=\"text\" style=\"width:98%;background:#F9F9F9;text-align:right\" name=\"amount" + lastRow + "\" id=\"amount" + lastRow + "\" value=\"" + amount + "\" readonly>";
                        h.innerHTML = "<input type=\"text\" style=\"width:98%;\" name=\"note" + lastRow + "\" id=\"note" + lastRow + "\" value=\"\">";
                        h.firstChild.value = note;
                        j.innerHTML = "<img src=\"<?php echo base_url()?>public/img/b_drop.png\" onclick=\"deleteRow(this)\" style=\"cursor:pointer;\">";

                        document.getElementById("hdnrowcnt").value = lastRow;
                        getGross();
                        $('#myModal').modal('hide');
                        return true;
                    }

					function closeModal(){
						$('#myModal').modal('hide');	
					}
					
					function deleteRow(r){
                        var table = document.getElementById("myTable");
                        var tbody = table.tBodies[0];
                        var row = r.parentNode.parentNode;

                        if (!tbody || tbody.rows.length <= 1) {
                            alert("Minimum of one row per transaction.");
                            return;
                        }

                        tbody.deleteRow(row.sectionRowIndex);

                        // Re-index the rows that actually remain in the table.
                        // Do not shift IDs by looking up old numeric IDs: that can
                        // create duplicate IDs when a middle row is deleted.
                        var fields = ["id", "isPackage", "item_type", "item_id", "bill_name", "qty", "rate", "discount_percent", "amount", "note"];

                        for (var i = 0; i < tbody.rows.length; i++) {
                            var newIndex = i + 1;
                            var inputs = tbody.rows[i].getElementsByTagName("input");

                            for (var j = 0; j < inputs.length; j++) {
                                var input = inputs[j];

                                for (var k = 0; k < fields.length; k++) {
                                    var prefix = fields[k];
                                    var suffix = input.name.substring(prefix.length);

                                    if (input.name.indexOf(prefix) === 0 && /^\d+$/.test(suffix)) {
                                        input.name = prefix + newIndex;
                                        input.id = prefix + newIndex;
                                        break;
                                    }
                                }
                            }

                            var numField = tbody.rows[i].querySelector('input[name="id' + newIndex + '"]');
                            if (numField) numField.value = newIndex + ". ";

                            var qtyField = tbody.rows[i].querySelector('input[name="qty' + newIndex + '"]');
                            if (qtyField) qtyField.className = String(newIndex);

                            var discountField = tbody.rows[i].querySelector('input[name="discount_percent' + newIndex + '"]');
                            if (discountField) discountField.setAttribute("onkeyup", "validate_item_discount(" + newIndex + ")");
                        }

                        document.getElementById("hdnrowcnt").value = tbody.rows.length;
                        getGross();
                    }

                    function validate_rate(id) {
                        var field = document.getElementById("rate" + id);
                        if (!field) return;
                        var value = field.value.trim();
                        if (value === "" || !/^\d{1,8}(\.\d{1,2})?$/.test(value) || Number(value) > 99999999.99) {
                            field.setCustomValidity("Enter a valid rate with no more than two decimal places.");
                        } else {
                            field.setCustomValidity("");
                        }
                        calculateItemAmount(id);
                        getGross();
                    }

                    function calculateItemAmount(id) {
                        var qty = Number(document.getElementById("qty" + id).value);
                        var rate = Number(document.getElementById("rate" + id).value);
                        var discountField = document.getElementById("discount_percent" + id);
                        var percent = Number(discountField.value);
                        if (!isFinite(percent) || percent < 0 || percent > 100) {
                            percent = 0;
                            discountField.value = "0";
                        }
                        var gross = Math.round((qty * rate + Number.EPSILON) * 100) / 100;
                        var discountAmount = Math.round((gross * percent / 100 + Number.EPSILON) * 100) / 100;
                        document.getElementById("amount" + id).value = Math.max(0, gross - discountAmount).toFixed(2);
                    }

                    function validate_item_discount(id) {
                        var field = document.getElementById("discount_percent" + id);
                        if (field.value === "" || !isFinite(Number(field.value)) || Number(field.value) < 0 || Number(field.value) > 100) field.value = "0";
                        calculateItemAmount(id);
                        getGross();
                    }

                    function getGross() {
                        var len = Number(document.getElementById("hdnrowcnt").value);
                        var subtotal = 0;
                        for (var i = 1; i <= len; i++) {
                            var amountField = document.getElementById("amount" + i);
                            if (amountField) subtotal += Number(amountField.value) || 0;
                        }
                        subtotal = Math.round((subtotal + Number.EPSILON) * 100) / 100;
                        var percent = Number(document.getElementById("discount_percent").value);
                        if (!isFinite(percent) || percent < 0 || percent > 100) percent = 0;
                        var invoiceDiscount = Math.round((subtotal * percent / 100 + Number.EPSILON) * 100) / 100;
                        document.getElementById("nGross").value = subtotal.toFixed(2);
                        document.getElementById("discount_amount").value = invoiceDiscount.toFixed(2);
                        document.getElementById("total_amount").value = Math.max(0, subtotal - invoiceDiscount).toFixed(2);
                    }

                    function validate_gross(id,nName){
                        calculateItemAmount(id);
                        getGross();
                    }

					function validate_input(id,name){
						//alert(document.getElementById(name+""+id).value);
						if(document.getElementById(name+""+id).value == "" || eval(document.getElementById(name+""+id).value) <= 0){
							alert("Please enter a valid "+name+".");
							document.getElementById(name+""+id).value = "0";
							validate_gross(id,name)
							getGross();	
							return false;		
						}else{
							validate_gross(id,name)
							getGross();	
						}
					}
					
					function validate_form(){
                        var rowCount = parseInt(document.getElementById("hdnrowcnt").value, 10);

                        if (!rowCount || rowCount < 1) {
                            alert('Minimum of one row per transaction.');
                            return false;
                        }

                        for (var i = 1; i <= rowCount; i++) {
                            var qtyField = document.getElementById("qty" + i);
                            var rateField = document.getElementById("rate" + i);
                            var discountField = document.getElementById("discount_percent" + i);
                            var amountField = document.getElementById("amount" + i);

                            if (!qtyField || !rateField || !discountField || !amountField) {
                                alert("Unable to validate item row " + i + ". Please refresh the invoice and try again.");
                                return false;
                            }

                            var qty = Number(qtyField.value);
                            var rate = Number(rateField.value);
                            var discountPercent = Number(discountField.value);
                            var amount = Number(amountField.value);

                            if (!isFinite(qty) || qty <= 0 || Math.floor(qty) !== qty ||
                                !isFinite(rate) || rate < 0 || rate > 99999999.99 || !/^\d{1,8}(\.\d{1,2})?$/.test(rateField.value.trim()) ||
                                !isFinite(discountPercent) || discountPercent < 0 || discountPercent > 100 ||
                                !isFinite(amount) || amount < 0) {
                                alert("Please check the quantity, rate, discount, and amount on item row " + i + ".");
                                return false;
                            }
                        }

                        return confirm('Are you sure you want to save?');
                    }

                    function stopEnterKey(evt) {
        				var evt = (evt) ? evt : ((event) ? event : null);
        				var node = (evt.target) ? evt.target : ((evt.srcElement) ? evt.srcElement : null);
        				if ((evt.keyCode == 13) && (node.type == "text")) { return false; }
    				}
    				document.onkeypress = stopEnterKey;
					 </script>
    </body>
</html>