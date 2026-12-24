<!DOCTYPE html>
<html>
<head>

        <meta charset="UTF-8">
        <title>Patient Master</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">

  <meta property="og:site_name" content="Hospital Management System Free Trial Demo">
  <meta property="og:title" content="Hospital Management System">
  <meta property="og:type" content="website">

        <link href="<?php echo base_url()?>public/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url();?>public/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url();?>public/css/ionicons.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url();?>public/css/AdminLTE.css" rel="stylesheet" type="text/css" />
        
        <style>
            .patient-result-footer { display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:10px; }
            .patient-result-count { color:#555; }
            .patient-empty { padding:30px 15px; }
            @media (max-width:767px) {
                .box-header .box-tools { position:static; margin:0; }
            }
        </style>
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
                    <h1>Patient Master</h1>
                    <ol class="breadcrumb">
                        <li><a href="<?php echo base_url()?>app/dashboard"><i class="fa fa-dashboard"></i> Home</a></li>
                        <li><a href="#">Patient Management</a></li>
                        <li class="active">Patient Master</li>
                    </ol>
                </section>

                <!-- Main content -->
                <section class="content">
                    <div class="box box-primary">
                        <div class="box-header">
                            <h3 class="box-title">Search Patients</h3>
                            <div class="box-tools pull-right">
                                <a href="<?php echo base_url();?>app/patient/addPatient" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i> Add New Patient</a>
                            </div>
                        </div>
                        <div class="box-body">
                            <?php if ($filterError !== ''): ?>
                                <div class="alert alert-warning" role="alert"><?php echo html_escape($filterError); ?></div>
                            <?php endif; ?>
                            <form method="get" action="<?php echo base_url().'app/patient/index'; ?>" class="form-search" autocomplete="off">
                                <div class="row">
                                    <div class="col-sm-6 form-group">
                                        <label for="search">Search patient</label>
                                        <input type="search" name="search" id="search" class="form-control input-sm" maxlength="160" placeholder="Patient number, name or phone number" value="<?php echo html_escape($filters['search']); ?>">
                                    </div>
                                    <div class="col-sm-3 form-group">
                                        <label for="sort">Sort By</label>
                                        <select name="sort" id="sort" class="form-control input-sm">
                                            <option value="latest" <?php echo $filters['sort'] === 'latest' ? 'selected' : ''; ?>>Latest Registered</option>
                                            <option value="oldest" <?php echo $filters['sort'] === 'oldest' ? 'selected' : ''; ?>>Oldest Registered</option>
                                            <option value="name" <?php echo $filters['sort'] === 'name' ? 'selected' : ''; ?>>Last Name (A–Z)</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-3 form-group">
                                        <label for="per_page">Records per page</label>
                                        <select name="per_page" id="per_page" class="form-control input-sm">
                                            <?php foreach (array('10','20','50','100') as $size): ?>
                                                <option value="<?php echo $size; ?>" <?php echo $size === $filters['per_page'] ? 'selected' : ''; ?>><?php echo $size; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <button class="btn btn-primary btn-sm" type="submit" id="btnSearch"><i class="fa fa-search"></i> Search</button>
                                <a class="btn btn-default btn-sm" href="<?php echo base_url().'app/patient/index'; ?>"><i class="fa fa-refresh"></i> Reset</a>
                            </form>
                        </div>
                    </div>

                    <?php echo $message; ?>
                    <div class="box">
                        <div class="box-header">
                            <h3 class="box-title">Patients</h3>
                        </div>
                        <?php if ($filterError === ''): ?>
                            <?php if ($firstRow > 0): ?>
                                <div class="box-body table-responsive no-padding">
                                    <?php echo $table; ?>
                                </div>
                            <?php else: ?>
                                <div class="box-body text-center text-muted patient-empty">No patients found. Try another search term.</div>
                            <?php endif; ?>
                            <div class="box-footer clearfix patient-result-footer">
                                <div class="patient-result-count" role="status">
                                    Showing <?php echo number_format($firstRow); ?>&ndash;<?php echo number_format($lastRow); ?> of <?php echo number_format($totalRows); ?> patients
                                </div>
                                <?php if ($pagination !== ''): ?>
                                    <nav aria-label="Patient result pages"><?php echo $pagination; ?></nav>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <div class="box-body text-muted">Correct the filters above and search again.</div>
                        <?php endif; ?>
                    </div>
                </section><!-- /.content -->
            </aside><!-- /.right-side -->
        </div><!-- ./wrapper -->
  
        
         <script src="<?php echo base_url();?>public/js/jquery.min.js"></script>
         <script src="<?php echo base_url();?>public/js/bootstrap.min.js" type="text/javascript"></script>     
        <script src="<?php echo base_url();?>public/js/AdminLTE/app.js" type="text/javascript"></script>
        
    </body>
</html>
