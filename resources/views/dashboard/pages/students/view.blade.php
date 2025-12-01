@extends('dashboard.layout.main')



@section('body')

<a href="{{ route('student.create') }}" class="btn btn-primary" >Add New Student</a>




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

                        <th class="lead-email">
                          <h6>name</h6>
                        </th>
                        <th class="lead-email">
                          <h6>email</h6>
                        </th>
                          <th class="lead-email">
                          <h6>year</h6>
                        </th>


                      </tr>
                      <!-- end table row-->
                    </thead>
                    <tbody>

                        @foreach ( $students as $key=>$value )

                      <tr>


                         <td class="min-width">
                          <p><a href="#0">{{ $value['name'] }}</a></p>
                        </td>

                        <td class="min-width">
                          <p><a href="#0">{{ $value['email'] }}</a></p>
                        </td>

                        <td class="min-width">
                          <p><a href="#0">{{ $value['year']['year'] }}</a></p>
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
