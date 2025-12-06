@extends('employe.layout.layout')

@section('content')

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">CMS Pages Employe</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">CMS Pages</li>
            </ol>
          </div>
        </div>
      </div>
    </div>
    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">

                <!-- pour le success message de formulaire -->
                @if (Session::has('success_message'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                       <strong>Success:</strong> {{(Session::get('success_message'))}}
                       <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                       <span aria-hidden="true">&times;</span>
                       </button>
                       </div>
                   @endif

            <div class="card">
              <div class="card-header">
                <h3 class="card-title">CMS Pages</h3>
                <a style="max-width: 150px; float:right; display: inline-block;" href="{{url('employe/add-edit-cms-page-employe')}}" class="btn btn-block btn-primary"> Add CMS Page </a>
              </div>
              <div class="card-body">
                <table id="cmspages" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>ID</th>
                      <th>Title</th>
                      <th>URL</th>
                      <th>Created On</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($CmsPages as $page)
                    <tr>
                      <td>{{ $page['id'] }}</td>
                      <td>{{ $page['title'] }}</td>
                      <td>{{ $page['url'] }}</td>
                      <td>{{ date("F j,Y, g:i a", strtotime($page['created_at'])); }}</td>
                      <td>
                        <!-- Pour icone active ou inactive -->
                        @if($page['status']==1)
                          <a class ="updateCmsPageStatus" id="page-{{ $page['id'] }}" page_id ="{{ $page['id'] }}" style='color:#3f6ed3' href ="javascript:void(0)">
                            <i class ="fas fa-toggle-on" status ="Active"></i>
                          </a>
                        @else
                          <a class ="updateCmsPageStatus" id="page-{{ $page['id']}}"  page_id ="{{ $page['id'] }}"  style="color:grey" href ="javascript:void(0)">
                            <i class ="fas fa-toggle-off" status ="Inactive"></i>
                          </a>
                        @endif
                        &nbsp; &nbsp;
                        <a  style='color:#3f6ed3;' href="{{url('employe/add-edit-cms-page-employe/'.$page['id']) }}" > <i class="fas fa-edit"></i> </a>
                        &nbsp; &nbsp;
                           <!-- !!!! ici si record cha,ge alors recordid change aussi concernant sweetAlert confirm delete !!! -->
                        <a  style='color:#3f6ed3;' class="confirmDelete" name="CMS Page" title="Delete CMS Page" href ="javascript:void(0)" record="cms-page" recordid="{{$page['id']}}" <?php //href="{{url('admin/delete-cms-page/'.$page['id']) }}"?> > <i class="fas fa-trash"></i> </a>

                      </td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
</div>

@endsection
