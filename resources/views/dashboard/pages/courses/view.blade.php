@extends('dashboard.layout.main')


@section('body')


<a href="{{ route('course.create') }}" class="btn btn-primary">Add New Course</a>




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
                          <h6>desc</h6>
                        </th>
                        <th class="lead-phone">
                          <h6>Price</h6>
                        </th>

                        <th>
                          <h6>Delete</h6>
                        </th>
                      </tr>
                      <!-- end table row-->
                    </thead>
                    <tbody>

                        @foreach ( $courses as $key=>$value )

                      <tr>
                        <td class="min-width">
                          <div class="lead">
                            <div class="lead-image">
                              <img src="{{ asset('storage/images/courses/'.$value['img']) }}" alt="" />
                            </div>
                            <div class="lead-text">
                              <p></p>
                            </div>
                          </div>
                        </td>

                         <td class="min-width">
                          <p><a href="{{ route("lesson.show" , $value->id ) }}">{{ $value['name'] }}</a></p>
                        </td>

                        <td class="min-width">
                          <p><a href="#0">{{ $value['desc'] }}</a></p>
                        </td>
                        <td class="min-width">
                          <p>{{ $value['price'] }}</p>
                        </td>
                        <td class="min-width">
                          {{-- <p>{{ $value['sub']['name'] }}</p> --}}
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
