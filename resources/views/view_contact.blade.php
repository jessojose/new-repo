@extends('layouts.master')
@extends('layouts.LinkScript')
@section('title', 'View Contact')

<!-- Content Header -->
@section('content-header')
<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>View Contact</h1>
      </div>
      <!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item active">View Contact</li>
        </ol>
      </div>
      <!-- /.col -->
    </div>
    <!-- /.row -->
  </div>
  <!-- /.container-fluid -->
</div>

@endsection

<!-- Content Section -->
@section('content')
<!-- Main content -->
<section class="content">
  <div class="container-fluid">
    <div class="row">
      <!-- Main column -->
      <div class="col-12">
        <div class="card card-primary card-outline">
          <div class="card-header">
            <h3 class="card-title">Inbox</h3>

            <div class="card-tools">
              <div class="input-group input-group-sm">
                <input
                  type="text"
                  class="form-control"
                  placeholder="Search Mail" />
                <div class="input-group-append">
                  <button class="btn btn-primary">
                    <i class="fas fa-search"></i>
                  </button>
                </div>
              </div>
            </div>
            <!-- /.card-tools -->
          </div>
          <!-- /.card-header -->
          <div class="card-body p-0">
            <div class="mailbox-controls">
              <!-- Check all button -->
              <button
                type="button"
                class="btn btn-default btn-sm checkbox-toggle">
                <i class="far fa-square"></i>
              </button>
              <div class="btn-group">
                <button type="button" class="btn btn-default btn-sm">
                  <i class="far fa-trash-alt"></i>
                </button>
                <button type="button" class="btn btn-default btn-sm">
                  <i class="fas fa-reply"></i>
                </button>
                <button type="button" class="btn btn-default btn-sm">
                  <i class="fas fa-share"></i>
                </button>
                <!-- New Mark as Read Button -->
                <button type="button" class="btn btn-default btn-sm">
                  <i class="fas fa-envelope-open-text"></i> Mark as Read
                </button>
              </div>
              <!-- /.btn-group -->
              <button type="button" class="btn btn-default btn-sm">
                <i class="fas fa-sync-alt"></i>
              </button>
              <div class="float-right">
                1-50/200
                <div class="btn-group">
                  <button type="button" class="btn btn-default btn-sm">
                    <i class="fas fa-chevron-left"></i>
                  </button>
                  <button type="button" class="btn btn-default btn-sm">
                    <i class="fas fa-chevron-right"></i>
                  </button>
                </div>
                <!-- /.btn-group -->
              </div>
              <!-- /.float-right -->
            </div>
            <div class="table-responsive mailbox-messages">
              <table class="table table-hover table-striped">
                <tbody>
                  <tr>
                    <th></th>
                    <th>Name</th>
                    <th>E-Mail</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th></th>
                    <th></th>
                    <!-- Added Action column -->
                  </tr>
                  <!-- Table Row 1 -->
                  <tr>
                    <td>
                      <div class="icheck-primary">
                        <input type="checkbox" value="" id="check1" />
                        <label for="check1"></label>
                      </div>
                    </td>
                    <td class="mailbox-name text-nowrap">Q1B</td>
                    <td class="mailbox-name text-nowrap">
                      q1b@gmail.com
                    </td>
                    <td class="mailbox-name text-nowrap">
                      <a href="read-mail.html" class="text-dark">This is a Subject</a>
                    </td>
                    <td>This is a Message From Q1b Health.....</td>
                    <td class="mailbox-date text-nowrap">
                      <i
                        class="fas fa-envelope-open" title="Mark as Read" aria-label="Mark as Read"
                        onclick="markAsRead('check1')"></i>
                    </td>
                    <td class="mailbox-date text-nowrap">5 mins ago</td>
                  </tr>
                  <!-- Table Row 2 -->
                  <tr>
                    <td>
                      <div class="icheck-primary">
                        <input type="checkbox" value="" id="check2" />
                        <label for="check2"></label>
                      </div>
                    </td>
                    <td class="mailbox-name text-nowrap text-dark">
                      UG DIET
                    </td>
                    <td class="mailbox-name text-nowrap text-dark">
                      ugdiet@gmail.com
                    </td>
                    <td class="mailbox-name text-nowrap">
                      <a href="read-mail.html" class="text-dark">This is a Subject</a>
                    </td>
                    <td>This is a Message From UG Diet......</td>
                    <td class="mailbox-date text-nowrap">
                      <i
                        class="fas fa-envelope-open" title="Mark as Read" aria-label="Mark as Read"
                        onclick="markAsRead('check2')"></i>
                    </td>
                    <td class="mailbox-date text-nowrap">
                      60 mins ago
                    </td>
                  </tr>
                  <!-- Table Row 3 -->
                  <tr>
                    <td>
                      <div class="icheck-primary">
                        <input type="checkbox" value="" id="check3" />
                        <label for="check3"></label>
                      </div>
                    </td>
                    <td class="mailbox-name text-nowrap text-dark">
                      <b class="text-dark">FITMASTER</b>
                    </td>
                    <td class="mailbox-name text-nowrap text-dark">
                      <b class="text-dark">fitmaster@gmail.com</b>
                    </td>
                    <td class="mailbox-name text-nowrap">
                      <a href="read-mail.html"><b class="text-dark">This is a Subject</b></a>
                    </td>
                    <td>
                      <b>This is a Message From Fit Master......</b>
                    </td>
                    <td class="mailbox-date text-nowrap">
                      <i
                        class="fas fa-envelope" title="Mark as Unread" aria-label="Mark as Unread"
                        onclick="markAsRead('check1')"></i>
                    </td>
                    <td class="mailbox-date text-nowrap">
                      8 hours ago
                    </td>
                  </tr>
                  <!-- Table Row 4 -->
                  <tr>
                    <td>
                      <div class="icheck-primary">
                        <input type="checkbox" value="" id="check4" />
                        <label for="check4"></label>
                      </div>
                    </td>
                    <td class="mailbox-name text-nowrap text-dark">
                      <b class="text-dark">FITNESS GUARD</b>
                    </td>
                    <td class="mailbox-name text-nowrap text-dark">
                      <b class="text-dark">fitnessguard@gmail.com</b>
                    </td>
                    <td class="mailbox-name text-nowrap">
                      <a href="read-mail.html"><b class="text-dark">This is a Subject</b></a>
                    </td>
                    <td>
                      <b>This is a Message From Fitness Guard......</b>
                    </td>
                    <td class="mailbox-date text-nowrap">
                      <i
                        class="fas fa-envelope" title="Mark as Unread" aria-label="Mark as Unread"
                        onclick="markAsRead('check1')"></i>
                    </td>
                    <td class="mailbox-date text-nowrap">
                      15 hours ago
                    </td>
                  </tr>
                  <!-- Table Row 5 -->
                  <tr>
                    <td>
                      <div class="icheck-primary">
                        <input type="checkbox" value="" id="check5" />
                        <label for="check5"></label>
                      </div>
                    </td>
                    <td class="mailbox-name text-nowrap text-dark">
                      <b class="text-dark">KERALA DIETITION</b>
                    </td>
                    <td class="mailbox-email text-nowrap text-dark">
                      <b class="text-dark">keraladietition@gmail.com</b>
                    </td>
                    <td class="mailbox-subject text-nowrap">
                      <a href="read-mail.html"><b class="text-dark">This is a Subject</b></a>
                    </td>
                    <td class="mailbox-message text-nowrap">
                      <b>This is a Message From kerala
                        Dietition......</b>
                    </td>
                    <td class="mailbox-date text-nowrap">
                      <i
                        class="fas fa-envelope" title="Mark as Unread" aria-label="Mark as Unread"
                        onclick="markAsRead('check1')"></i>
                    </td>
                    <td class="mailbox-date text-nowrap">
                      20 hours ago
                    </td>
                  </tr>
                </tbody>
              </table>
              <!-- /.table -->
            </div>
            <!-- /.mail-box-messages -->
          </div>
          <!-- /.card-body -->
        </div>
        <!-- /.card -->
      </div>
      <!-- /.col -->
    </div>
    <!-- /.row -->
  </div>
  <!-- /.container-fluid -->
</section>
<!-- /.content -->
</div>
@endsection