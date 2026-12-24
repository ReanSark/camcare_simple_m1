<!DOCTYPE html>
<html>
<head>

        <meta charset="UTF-8">
        <title>Out-Patient Master</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">

  <meta property="og:site_name" content="Hospital Management System">
  <meta property="og:title" content="Hospital Management System">
  <meta property="og:type" content="website">

        <link href="<?php echo base_url()?>public/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url();?>public/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url();?>public/css/ionicons.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url();?>public/css/AdminLTE.css" rel="stylesheet" type="text/css" />
        
        <style>
            .opd-date-presets { display: flex; flex-wrap: wrap; gap: 5px; }
            .opd-date-presets .active { background: #3c8dbc; color: #fff; border-color: #367fa9; }
            .opd-empty-state { padding: 30px 15px; }
            .opd-result-footer { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; }
            .opd-result-count { color: #555; }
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
                    <h1>Out-Patient Master</h1>
                    <ol class="breadcrumb">
                        <li><a href="<?php echo base_url()?>app/dashboard"><i class="fa fa-dashboard"></i> Home</a></li>
                        <li><a href="#">Patient Management</a></li>
                        <li><a href="#">OPD</a></li>
                        <li class="active">Out-Patient Master</li>
                    </ol>
                </section>

                <!-- Main content -->
                <section class="content">
                    <div class="box box-primary">
                        <div class="box-header">
                            <h3 class="box-title">Search OPD Patient</h3>
                        </div>
                        <div class="box-body">
                            <?php if ($filterError !== ''): ?>
                                <div class="alert alert-warning" role="alert"><?php echo html_escape($filterError); ?></div>
                            <?php endif; ?>
                            <form method="get" action="<?php echo base_url().'app/opd/index'; ?>" id="opd-search-form" autocomplete="off">
                                <div class="row">
                                    <div class="col-sm-6 form-group">
                                        <label for="search">Search patient</label>
                                        <input type="search" class="form-control input-sm" name="search" id="search" placeholder="OPD No., Patient No. or full name" value="<?php echo html_escape($filters['search']); ?>">
                                    </div>
                                    <div class="col-sm-3 form-group">
                                        <label for="status">Status</label>
                                        <select name="status" id="status" class="form-control input-sm">
                                            <option value="" <?php echo $filters['status'] === '' ? 'selected' : ''; ?>>All Statuses</option>
                                            <option value="Pending" <?php echo $filters['status'] === 'Pending' ? 'selected' : ''; ?>>Checked In</option>
                                            <option value="Discharged" <?php echo $filters['status'] === 'Discharged' ? 'selected' : ''; ?>>Discharged</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-3 form-group">
                                        <label for="per_page">Records per page</label>
                                        <select name="per_page" id="per_page" class="form-control input-sm">
                                            <?php foreach (array('10', '20', '50', '100') as $size): ?>
                                                <option value="<?php echo $size; ?>" <?php echo $filters['per_page'] === $size ? 'selected' : ''; ?>><?php echo $size; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Visit date range</label>
                                    <div id="opd-date-presets" class="opd-date-presets" role="group" aria-label="Visit date presets">
                                        <?php foreach ($datePresets as $label => $dates): ?>
                                            <button type="button" class="btn btn-default btn-sm opd-date-preset" data-from="<?php echo html_escape($dates[0]); ?>" data-to="<?php echo html_escape($dates[1]); ?>" aria-pressed="false"><?php echo html_escape($label); ?></button>
                                        <?php endforeach; ?>
                                        <button type="button" id="opd-custom-date" class="btn btn-default btn-sm" aria-pressed="false">Custom</button>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-6 col-md-3 form-group">
                                        <label for="cFrom">From Date</label>
                                        <input class="form-control input-sm" type="date" name="cFrom" id="cFrom" value="<?php echo html_escape($filters['cFrom']); ?>">
                                    </div>
                                    <div class="col-sm-6 col-md-3 form-group">
                                        <label for="cTo">To Date</label>
                                        <input class="form-control input-sm" type="date" name="cTo" id="cTo" value="<?php echo html_escape($filters['cTo']); ?>">
                                    </div>
                                    <div class="col-sm-6 col-md-3 form-group">
                                        <label for="department">Department</label>
                                        <select name="department" id="department" class="form-control input-sm camcare-select" style="width: 100%;">
                                            <option value="">All Departments</option>
                                            <?php $departmentFound = FALSE; ?>
                                            <?php foreach ($departmentList as $department): ?>
                                                <?php $selected = $filters['department'] === (string) $department->department_id; $departmentFound = $departmentFound || $selected; ?>
                                                <option value="<?php echo html_escape((string) $department->department_id); ?>" <?php echo $selected ? 'selected' : ''; ?>><?php echo html_escape((string) $department->dept_name); ?></option>
                                            <?php endforeach; ?>
                                            <?php if ($filters['department'] !== '' && !$departmentFound): ?>
                                                <option value="<?php echo html_escape($filters['department']); ?>" selected>Department ID: <?php echo html_escape($filters['department']); ?></option>
                                            <?php endif; ?>
                                        </select>
                                    </div>
                                    <div class="col-sm-6 col-md-3 form-group">
                                        <label for="doctor">Consultant Doctor</label>
                                        <select name="doctor" id="doctor" class="form-control input-sm camcare-select" style="width: 100%;">
                                            <option value="">All Doctors</option>
                                            <?php $doctorFound = FALSE; ?>
                                            <?php foreach ($doctorList as $doctor): ?>
                                                <?php $selected = $filters['doctor'] === (string) $doctor->user_id; $doctorFound = $doctorFound || $selected; ?>
                                                <option value="<?php echo html_escape((string) $doctor->user_id); ?>" <?php echo $selected ? 'selected' : ''; ?>><?php echo html_escape((string) $doctor->name); ?></option>
                                            <?php endforeach; ?>
                                            <?php if ($filters['doctor'] !== '' && !$doctorFound): ?>
                                                <option value="<?php echo html_escape($filters['doctor']); ?>" selected>Doctor ID: <?php echo html_escape($filters['doctor']); ?></option>
                                            <?php endif; ?>
                                        </select>
                                    </div>
                                </div>
                                <p class="help-block">Choose a preset or enter both dates. Leave both dates empty to search all dates.</p>
                                <button class="btn btn-sm btn-primary" id="btnSearch" type="submit"><i class="fa fa-search"></i> Search</button>
                                <a class="btn btn-sm btn-default" href="<?php echo base_url().'app/opd/index'; ?>"><i class="fa fa-refresh"></i> Reset</a>
                            </form>
                        </div>
                    </div>

                    <?php echo $message; ?>
                    <div class="box">
                        <div class="box-header">
                            <h3 class="box-title">OPD Patients</h3>
                        </div>
                        <?php if ($filterError === ''): ?>
                            <?php if ($firstRow > 0): ?>
                                <div class="box-body table-responsive no-padding">
                                    <?php echo $table; ?>
                                </div>
                            <?php else: ?>
                                <div class="box-body text-center text-muted opd-empty-state">
                                    No OPD visits match your search. Try another keyword or date range.
                                </div>
                            <?php endif; ?>
                            <div class="box-footer clearfix opd-result-footer">
                                <div class="opd-result-count" role="status">
                                    Showing <?php echo number_format($firstRow); ?>&ndash;<?php echo number_format($lastRow); ?> of <?php echo number_format($totalRows); ?> records
                                </div>
                                <?php if ($pagination !== ''): ?>
                                    <nav aria-label="OPD result pages"><?php echo $pagination; ?></nav>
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
        <?php $this->load->view('include/camcare_select'); ?>
        <script>
            (function () {
                var from = document.getElementById('cFrom');
                var to = document.getElementById('cTo');
                var presets = document.querySelectorAll('.opd-date-preset');
                var custom = document.getElementById('opd-custom-date');

                function active(button, isActive) {
                    button.classList.toggle('active', isActive);
                    button.setAttribute('aria-pressed', isActive ? 'true' : 'false');
                }

                function highlight(preferred) {
                    var match = null;
                    for (var i = 0; i < presets.length; i++) {
                        if (from.value === presets[i].getAttribute('data-from') &&
                            to.value === presets[i].getAttribute('data-to')) {
                            if (!match || presets[i] === preferred) match = presets[i];
                        }
                    }
                    if (preferred === custom) match = null;
                    for (var i = 0; i < presets.length; i++) {
                        active(presets[i], presets[i] === match);
                    }
                    active(custom, match === null);
                }

                for (var i = 0; i < presets.length; i++) {
                    presets[i].addEventListener('click', function () {
                        from.value = this.getAttribute('data-from');
                        to.value = this.getAttribute('data-to');
                        highlight(this);
                    });
                }
                custom.addEventListener('click', function () {
                    highlight(custom);
                    from.focus();
                });
                from.addEventListener('change', function () { highlight(); });
                to.addEventListener('change', function () { highlight(); });
                highlight();
            }());
        </script>

    </body>
</html>
