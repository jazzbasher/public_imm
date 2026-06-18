@extends('adminlte::page')

@section('subtitle', 'Admin Dash')

@section('content_top_nav_right')
            {{ Breadcrumbs::render('adminhome') }}
@endsection

@section('css')
@stop 

@section('content')

    <section class="content" style="margin-top: 5px;">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
              <div class="inner">
                <h3>{{ $leadscount }}</h3>
                <p>New Customer Leads</p>
              </div>
              <div class="icon">
                <i class="fas fa-users"></i>
              </div>
              <a href="{{ route('admin.nbd.leads') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-success">
              <div class="inner">
                <h3>{{ $oppcount }}</h3>
                <p>New Opportunities</p>
              </div>
              <div class="icon">
                <i class="fas fa-lightbulb"></i>
              </div>
              <a href="{{ route('admin.nbd.opps') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
              <div class="inner">
                <h3>{{ $pipelinecount }}</h3>
                <p>Vending Pipeline</p>
              </div>
              <div class="icon">
                <i class="fas fa-wave-square"></i>
              </div>
              <a href="{{ route('admin.nbd.pipelines') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
              <div class="inner">
                <h3>
                  @isset($sumtotal )
                      $
                  @endisset
                    {{ $sumtotal !== null ? number_format($sumtotal,0) : '' }}

              </h3>
                <p>Potential Revenue</p>
              </div>
              <div class="icon">
                <i class="fas fa-search-dollar"></i>
              </div>
              <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
        </div>
        <div class="row">
          <section class="col-lg-12 connectedSortable">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">
                  <i class="fas fa-child mr-1"></i>
                  Sales Crew
                </h3>               
              </div>
              <div class="card-body">
                    <table class="table" role="table">
                      <thead>
                        <tr>
                          <th scope="col">Name</th>
                          <th scope="col">New Leads</th>
                          <th scope="col">New Opps</th>
                          <th scope="col">Joint Calls</th>
                          <th scope="col">Conversions</th>
                          <th scope="col">Vending Pipelines</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach($userleads as $userlead)
                        <tr class="align-middle">
                          <td><a href="{{ route('sales.user', ['id' => $userlead->id]) }}" class="text-reset">{{ $userlead->name }}</a></td>
                          <td>{{ $userlead->newcustomerleads_count }}</td>
                          <td>{{ $userlead->newopps_count }}</td>
                          <td>{{ $userlead->jointcalls_count }}</td>
                          <td>{{ $userlead->conversions_count }}</td>
                          <td>{{ $userlead->pipelines_count }}</td>
                        </tr>            
                        @endforeach                     
                      </tbody>
                    </table>
                  </div>
            </div>
          </section>
        </div>
      </div>
    </section>
  </div>
@stop

@push('css')
@endpush

@push('js')
@endpush