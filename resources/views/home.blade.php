@php
  $class_theme = session('user_settings.class_theme', '');
@endphp
@extends('layouts.app')

@section('content')
  <!-- Navbar -->
  <nav class="navbar navbar-main navbar-expand-lg  px-0 mx-4 shadow-none border-radius-xl z-index-sticky " id="navbarBlur" data-scroll="false">
    <div class="container-fluid py-1 px-3">
      @include('layouts.navbars.auth.topnav', ['title' => 'Home'])
      @include('layouts.navbars.auth.topnav-withdatetime')
    </div>
  </nav>
  <!-- End Navbar -->

  <div class="container-fluid">
    <div class="row mt-4">
      <div class="col-12">
        {{-- <div class="card shadow-sm" style="background-image: url('{{ asset('assets/img/tp204-background-10.jpg') }}'); background-size: cover; background-position: center; background-repeat: no-repeat;"> --}}
        <div class="card shadow-sm" style="background-image: url('{{ isset($class_theme) && $class_theme == 'dark' ? asset('assets/img/blue gradient technology wave line_8802318.png') : asset('assets/img/tp204-background-10.jpg') }}'); background-size: cover; background-position: center; background-repeat: no-repeat;">
          <div class="card-body p-5 pb-0">
            <div class="d-flex my-auto">
              <div class="text-center mx-auto mb-2 mb-5">
                <h3 class="h3">Welcome to</h3>
                <h1 class="text-info text-gradient">ICTS HelpDesk</h1>
              </div>
            </div>
            {{-- <div class="row">
              <div class="col-lg-12 text-center mx-auto mb-2 mb-5">
                <h3 class="h3">Welcome to</h3>
                <h1 class="text-info text-gradient">Investment Coordination Committee (ICC) Portal</h1>
              </div>
            </div> --}}
            <div class="row">
              <div class="col-lg-12 mx-auto pb-4">
                <p>
                  The ICTS Helpdesk System serves as the central platform for managing and tracking all information and communication technology (ICT) - related concerns within DEPDev. It provides an efficient and organized way for employees to submit technical issues, service requests, and support inquiries directly to the ICT Support Team.
                </p>
                <p>
                  Through the system, users can easily report hardware problems (such as malfunctioning desktops, laptops, printers, or other peripherals), network and internet connectivity issues, software bugs, and system access concerns. Each request is properly logged, categorized, and assigned to the appropriate ICT personnel for timely resolution.
                </p>
                <p>
                  The helpdesk also supports status tracking, allowing users to monitor the progress of their tickets — from submission and acknowledgment to resolution and closure. This ensures transparency, accountability, and faster response times.
                </p>
                <p>
                  In addition, the ICTS Helpdesk serves as a valuable tool for data-driven ICT management, providing insights on recurring issues, service performance, and workload distribution. Over time, it helps improve operational efficiency, enhances user satisfaction, and ensures that ICT resources are maintained and optimized effectively.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    @if ($homeannouncement->start_date <= \Carbon\Carbon::now() && $homeannouncement->end_date >= \Carbon\Carbon::now())
      @include('components.home-announcement')
    @endif
    @include('layouts.footers.auth.footer')
    @php
      $birthdate = auth()->user()->birthday ? \Carbon\Carbon::parse(auth()->user()->birthday) : null;
    @endphp
    @if($birthdate && $birthdate->isSameDay(\Carbon\Carbon::now()->setYear($birthdate->year)))
      @include('others.hbd')
    @endif
  </div>
@endsection

@push('js')
  <script src="/assets/js/plugins/chartjs.min.js"></script>
  <script>
    var table = null;
    
    $(document).ready(function() {
    });
  </script>
@endpush
