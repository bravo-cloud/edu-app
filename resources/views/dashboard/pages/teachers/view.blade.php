@extends('dashboard.layout.main')



@section('body')

<a href="{{ route('teacher.create') }}" class="btn btn-primary" >Add New Teacher</a>




        <div class="tables-wrapper">
          <div class="row">
            <div class="col-lg-12">
              <div class="card-style mb-30">
                <h6 class="mb-10">Data Table</h6>
                <p class="text-sm mb-20">
                  For basic styling—light padding and only horizontal
                  dividers—use the class table.
                </p>
                <div class="table-wrapper table-responsive">
                  <table class="table">
                    <thead>
                      <tr>
                        <th class="lead-info">
                          <h6>Image</h6>
                        </th>
                        <th class="lead-email">
                          <h6>Name</h6>
                        </th>
                        <th class="lead-email">
                          <h6>Email</h6>
                        </th>
                        <th class="lead-phone">
                          <h6>Phone No</h6>
                        </th>
                        <th class="lead-company">
                          <h6>subject</h6>
                        </th>
                        <th>
                          <h6>Delete</h6>
                        </th>
                      </tr>
                      <!-- end table row-->
                    </thead>
                    <tbody>

                        @foreach ( $teachers as $key=>$value )

                      <tr>
                        <td class="min-width">
                          <div class="lead">
                            <div class="lead-image">
                              <img src="{{ asset('storage/images/teachers/'.$value['img']) }}" alt="" />
                            </div>
                            <div class="lead-text">
                              <p></p>
                            </div>
                          </div>
                        </td>

                         <td class="min-width">
                          <p><a href="#0">{{ $value['email'] }}</a></p>
                        </td>

                        <td class="min-width">
                          <p><a href="#0">{{ $value['name'] }}</a></p>
                        </td>
                        <td class="min-width">
                          <p>{{ $value['phone'] }}</p>
                        </td>
                        <td class="min-width">
                          <p>{{ $value['sub']['name'] }}</p>
                        </td>

                        <td>
                          <div class="action">
                            <button class="text-danger">
                              <i class="lni lni-trash-can"></i>
                            </button>
                          </div>
                        </td>
                      </tr>
                        @endforeach




                    </tbody>
                  </table>
                  <!-- end table -->
                </div>
              </div>
              <!-- end card -->
            </div>
            <!-- end col -->
          </div>
          <!-- end row -->


          <!-- end row -->
        </div>
@endsection
