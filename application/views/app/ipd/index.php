<!DOCTYPE html>
<html>
<head>

        <meta charset="UTF-8">
        <title>In-Patient Master</title>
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
            .ipd-date-presets { display: flex; flex-wrap: wrap; gap: 5px; }
            .ipd-date-presets .active { background: #3c8dbc; color: #fff; border-color: #367fa9; }
            .ipd-empty-state { padding: 30px 15px; }
            .ipd-result-footer { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; }
            .ipd-result-count { color: #555; }
            .ipd-summary { display:block; text-align:left; width:100%; background:#fff; color:#333; border:0; border-top:3px solid #3c8dbc; padding:14px 16px; margin-bottom:14px; border-radius:3px; min-height:90px; }
            .ipd-summary:hover, .ipd-summary:focus { background:#f5f8fa; color:#333; text-decoration:none; }
            .ipd-summary-label { display:block; color:#555; font-size:13px; }
            .ipd-summary strong { display:block; font-size:28px; line-height:1.25; margin-top:5px; }
            .ipd-summary .text-green { color:#008d4c; }
            .ipd-summary .text-blue { color:#3c8dbc; }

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
                    <h1>In-Patient Master</h1>
                    <ol class="breadcrumb">
                        <li><a href="<?php echo base_url()?>app/dashboard"><i class="fa fa-dashboard"></i> Home</a></li>
                        <li><a href="#">Patient Management</a></li>
                        <li><a href="#">IPD</a></li>
                        <li class="active">In-Patient Master</li>
                    </ol>
                </section>

                <!-- Main content -->
                <section class="content">
                    <div class="row ipd-summary-row">
                        <div class="col-sm-6 col-md-3">
                            <a class="ipd-summary box" href="<?php echo html_escape($summaryLinks['admitted']); ?>">
                                <span class="ipd-summary-label">Currently Admitted</span>
                                <strong class="text-green"><?php echo number_format($summary['admitted']); ?></strong>
                            </a>
                        </div>
                        <div class="col-sm-6 col-md-3">
                            <a class="ipd-summary box" href="<?php echo html_escape($summaryLinks['admitted_today']); ?>">
                                <span class="ipd-summary-label">Admitted Today</span>
                                <strong class="text-blue"><?php echo number_format($summary['admitted_today']); ?></strong>
                            </a>
                        </div>
                        <div class="col-sm-6 col-md-3">
                            <a class="ipd-summary box" href="<?php echo html_escape($summaryLinks['discharged_today']); ?>">
                                <span class="ipd-summary-label">Discharged Today</span>
                                <strong><?php echo number_format($summary['discharged_today']); ?></strong>
                            </a>
                        </div>
                        <div class="col-sm-6 col-md-3">
                            <button type="button" class="ipd-summary box" data-toggle="modal" data-target="#availableBeds">
                                <span class="ipd-summary-label">Available Beds</span>
                                <strong class="text-green"><?php echo number_format(count($availableBeds)); ?></strong>
                            </button>
                        </div>
                    </div>

                    <div class="modal fade" id="availableBeds" tabindex="-1" role="dialog" aria-labelledby="availableBedsLabel">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
                                    <h4 class="modal-title" id="availableBedsLabel">Available Beds</h4>
                                </div>
                                <div class="modal-body table-responsive">
                                    <?php if (empty($availableBeds)): ?>
                                        <p class="text-muted">No vacant active beds are available.</p>
                                    <?php else: ?>
                                        <table class="table table-striped table-hover">
                                            <thead><tr><th>Room Category</th><th>Room</th><th>Bed</th></tr></thead>
                                            <tbody>
                                                <?php foreach ($availableBeds as $vacant): ?>
                                                    <tr>
                                                        <td><?php echo html_escape((string) $vacant->category_name); ?></td>
                                                        <td><?php echo html_escape((string) $vacant->room_name); ?></td>
                                                        <td><?php echo html_escape((string) $vacant->bed_name); ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    <?php endif; ?>
                                    <p class="help-block">Availability is shown when this page loads. The system checks again before admission or transfer.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="box box-primary">
                        <div class="box-header">
                            <h3 class="box-title">Search IPD Patient</h3>
                        </div>
                        <div class="box-body">
                            <?php if ($filterError !== ''): ?>
                                <div class="alert alert-warning" role="alert"><?php echo html_escape($filterError); ?></div>
                            <?php endif; ?>
                            <form method="get" action="<?php echo base_url().'app/ipd/index'; ?>" id="ipd-search-form" autocomplete="off">
                                <div class="row">
                                    <div class="col-sm-5 form-group">
                                        <label for="search">Search patient</label>
                                        <input type="search" class="form-control input-sm" name="search" id="search" placeholder="IPD No., Patient No. or full name" value="<?php echo html_escape($filters['search']); ?>">
                                    </div>
                                    <div class="col-sm-3 form-group">
                                        <label for="status">Status</label>
                                        <select name="status" id="status" class="form-control input-sm">
                                            <option value="" <?php echo $filters['status'] === '' ? 'selected' : ''; ?>>All Statuses</option>
                                            <option value="Pending" <?php echo $filters['status'] === 'Pending' ? 'selected' : ''; ?>>Checked In</option>
                                            <option value="Discharged" <?php echo $filters['status'] === 'Discharged' ? 'selected' : ''; ?>>Discharged</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-2 form-group">
                                        <label for="per_page">Records per page</label>
                                        <select name="per_page" id="per_page" class="form-control input-sm">
                                            <?php foreach (array('10', '20', '50', '100') as $size): ?>
                                                <option value="<?php echo $size; ?>" <?php echo $filters['per_page'] === $size ? 'selected' : ''; ?>><?php echo $size; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-sm-2 form-group">
                                        <label for="date_field">Date Type</label>
                                        <select name="date_field" id="date_field" class="form-control input-sm">
                                            <option value="admission" <?php echo $filters['date_field'] === 'admission' ? 'selected' : ''; ?>>Admission Date</option>
                                            <option value="discharge" <?php echo $filters['date_field'] === 'discharge' ? 'selected' : ''; ?>>Discharge Date</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Date range</label>
                                    <div id="ipd-date-presets" class="ipd-date-presets" role="group" aria-label="Date presets">
                                        <?php foreach ($datePresets as $label => $dates): ?>
                                            <button type="button" class="btn btn-default btn-sm ipd-date-preset" data-from="<?php echo html_escape($dates[0]); ?>" data-to="<?php echo html_escape($dates[1]); ?>" aria-pressed="false"><?php echo html_escape($label); ?></button>
                                        <?php endforeach; ?>
                                        <button type="button" id="ipd-custom-date" class="btn btn-default btn-sm" aria-pressed="false">Custom</button>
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
                                        <label for="doctor">Incharge Doctor</label>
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
                                                                <div class="row">
                                    <div class="col-sm-6 col-md-3 form-group">
                                        <label for="category">Room Category</label>
                                        <select name="category" id="category" class="form-control input-sm camcare-select" style="width:100%">
                                            <option value="">All Categories</option>
                                            <?php foreach ($categories as $category): ?>
                                                <option value="<?php echo html_escape((string) $category->category_id); ?>" <?php echo $filters['category'] === (string) $category->category_id ? 'selected' : ''; ?>><?php echo html_escape((string) $category->category_name); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-sm-6 col-md-3 form-group">
                                        <label for="room">Room</label>
                                        <select name="room" id="room" class="form-control input-sm camcare-select" style="width:100%">
                                            <option value="">All Rooms</option>
                                            <?php foreach ($rooms as $room): ?>
                                                <option value="<?php echo html_escape((string) $room->room_master_id); ?>" data-category="<?php echo html_escape((string) $room->category_id); ?>" <?php echo $filters['room'] === (string) $room->room_master_id ? 'selected' : ''; ?>><?php echo html_escape(trim((string) $room->category_name.' / '.(string) $room->room_name)); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-sm-6 col-md-3 form-group">
                                        <label for="bed">Bed</label>
                                        <select name="bed" id="bed" class="form-control input-sm camcare-select" style="width:100%">
                                            <option value="">All Beds</option>
                                            <?php foreach ($beds as $bed): ?>
                                                <option value="<?php echo html_escape((string) $bed->room_bed_id); ?>" data-category="<?php echo html_escape((string) $bed->category_id); ?>" data-room="<?php echo html_escape((string) $bed->room_master_id); ?>" <?php echo $filters['bed'] === (string) $bed->room_bed_id ? 'selected' : ''; ?>><?php echo html_escape(trim((string) $bed->room_name.' / '.(string) $bed->bed_name)); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-sm-6 col-md-3 form-group">
                                        <label for="sort">Sort By</label>
                                        <select name="sort" id="sort" class="form-control input-sm">
                                            <option value="latest" <?php echo $filters['sort'] === 'latest' ? 'selected' : ''; ?>>Latest Admission</option>
                                            <option value="oldest" <?php echo $filters['sort'] === 'oldest' ? 'selected' : ''; ?>>Oldest Admission</option>
                                            <option value="name" <?php echo $filters['sort'] === 'name' ? 'selected' : ''; ?>>Patient Name (A–Z)</option>
                                        </select>
                                    </div>
                                </div>
                                <p class="help-block">Choose Admission Date or Discharge Date. Discharge Date automatically selects Discharged and excludes records without a recorded discharge time.</p>
                                <button class="btn btn-sm btn-primary" id="btnSearch" type="submit"><i class="fa fa-search"></i> Search</button>
                                <a class="btn btn-sm btn-default" href="<?php echo base_url().'app/ipd/index'; ?>"><i class="fa fa-refresh"></i> Reset</a>
                            </form>
                        </div>
                    </div>

                    <?php echo $message; ?>
                    <div class="box">
                        <div class="box-header">
                            <h3 class="box-title">IPD Patients</h3>
                        </div>
                        <?php if ($filterError === ''): ?>
                            <?php if ($firstRow > 0): ?>
                                <div class="box-body table-responsive no-padding">
                                    <?php echo $table; ?>
                                </div>
                            <?php else: ?>
                                <div class="box-body text-center text-muted ipd-empty-state">
                                    No IPD records match your search. Try another keyword or filter.
                                </div>
                            <?php endif; ?>
                            <div class="box-footer clearfix ipd-result-footer">
                                <div class="ipd-result-count" role="status">
                                    Showing <?php echo number_format($firstRow); ?>&ndash;<?php echo number_format($lastRow); ?> of <?php echo number_format($totalRows); ?> records
                                </div>
                                <?php if ($pagination !== ''): ?>
                                    <nav aria-label="IPD result pages"><?php echo $pagination; ?></nav>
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
                var presets = document.querySelectorAll('.ipd-date-preset');
                var custom = document.getElementById('ipd-custom-date');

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
        <script>
            jQuery(function ($) {
                var category = $('#category'), room = $('#room'), bed = $('#bed');
                $('#date_field').on('change', function () {
                    if (this.value === 'discharge') $('#status').val('Discharged');
                });
                $('#status').on('change', function () {
                    if (this.value !== 'Discharged' && $('#date_field').val() === 'discharge') $('#date_field').val('admission');
                });
                var rooms = room.find('option').map(function () { return this.cloneNode(true); }).get();
                var beds = bed.find('option').map(function () { return this.cloneNode(true); }).get();

                function refill(select, items, predicate, preserve) {
                    var selected = preserve ? select.val() : '';
                    select.empty();
                    items.forEach(function (option) {
                        if (!option.value || predicate(option)) select.append(option.cloneNode(true));
                    });
                    select.val(selected || '');
                    if (select.val() === null) select.val('');
                    select.trigger('change.select2');
                }
                function refreshBeds(preserve) {
                    refill(bed, beds, function (option) {
                        return (!category.val() || option.getAttribute('data-category') === category.val()) &&
                            (!room.val() || option.getAttribute('data-room') === room.val());
                    }, preserve);
                }
                category.on('change', function () {
                    refill(room, rooms, function (option) {
                        return !category.val() || option.getAttribute('data-category') === category.val();
                    }, true);
                    refreshBeds(true);
                });
                room.on('change', function () { refreshBeds(true); });
            });
        </script>

    </body>
</html>
