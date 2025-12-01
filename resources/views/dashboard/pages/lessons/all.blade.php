@extends('dashboard.layout.main')


@section('body')




<div class="d-flex gap-3 ">

                <div class="col-lg-4">
              <div class="card-style mb-30">
                <h6 class="mb-10">Striped Table</h6>
                <p class="text-sm mb-20">
                  For Striped Table—light padding and only horizontal
                  dividers.
                </p>
                <div class="table-wrapper table-responsive">
                  <table class="table striped-table">
                    <thead>
                      <tr>
                        <th></th>
                        <th>
                          <h6> lesson name</h6>
                        </th>

                        <th>
                          <h6> video</h6>
                        </th>

                        <th>
                          <h6>delete</h6>
                        </th>
                      </tr>
                      <!-- end table row-->
                    </thead>
                    <tbody>


                        @foreach ( $lessons as $key=> $value )

                      <tr>
                        <td>
                          {{ ++$key }}
                        </td>
                        <td>
                          <p>{{ $value['title'] }}</p>
                        </td>


                        <td>
                          <p> <video style="width: 80px" src="{{ asset("storage/videos/$value->video") }}"></video> </p>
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





<div class="card-style w-50">
                <h6 class="mb-15">Add New Course</h6>
                <p class="text-sm mb-25">
                  Start creating the best possible user experience for you
                  customers.
                </p>


                <form action="{{ route("lesson.store") }}" enctype="multipart/form-data"  method="post">
                    @csrf


                    @error('course_id')
                    {{$message}}
                    @enderror
                    <input type="hidden" name="course_id" value="{{ $id }}">

                  <div class="row ">
                                        @error('title')
                    {{$message}}
                    @enderror
                    <div class="col-12">
                      <div class="input-style-1">
                        <label> Name</label>
                        <input name="title" type="text" placeholder="Name" />
                      </div>
                    </div>



                      <div class="row ">
                                            @error('vid')
                    {{$message}}
                    @enderror
                    <div class="col-12">
                      <div class="input-style-1">
                        <label> Video</label>
                        <input name="vid" type="file" placeholder="Name" />
                      </div>
                    </div>







                    <div class="col-6 ">
                      <div class="button-group d-flex justify-content-center flex-wrap">
                        <button class="main-btn primary-btn btn-hover w-100 text-center">
                        Add Course
                        </button>
                      </div>
                    </div>
                  </div>
                  <!-- end row -->
                </form>
              </div>


</div>

@endsection
