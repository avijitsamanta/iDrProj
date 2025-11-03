@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
  <!--begin::App Content Header-->
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6"><h3 class="mb-0">Dashboard</h3></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
          </ol>
        </div>
      </div>
    </div>
  </div>
  <!--end::App Content Header-->

  <!--begin::App Content-->
  <div class="app-content">
    <div class="container-fluid">
      {{-- Paste your dashboard rows/boxes/cards here from index.blade.php --}}
    </div>
  </div>
  <!--end::App Content-->
@endsection

@push('scripts')
<script>
  // Move your inline JS initializers (ApexCharts, jsVectorMap, Sortable, etc.) here
</script>
@endpush