@extends('dashboard.layout.main')



@section('body')
              <div class="card-style ">
                <h6 class="mb-15">Add New Year</h6>
                <p class="text-sm mb-25">
                  Start creating the best possible user experience for you
                  customers.
                </p>
                <form action="{{ route('student.store') }}" enctype="multipart/form-data"  method="post">
                    @csrf
                  <div class="row ">
                    <div class="col-12">
                      <div class="input-style-1">
                        <label> Name</label>
                        <input name="name" type="text" placeholder="Name" />
                      </div>
                    </div>


                                      <div class="row ">
                    <div class="col-12">
                      <div class="input-style-1">
                        <label> email</label>
                        <input name="email" type="text" placeholder="Email" />
                      </div>
                    </div>



                                      <div class="row ">
                    <div class="col-12">
                      <div class="input-style-1">
                        <label> password</label>
                        <input name="password" type="password" placeholder="password" />
                      </div>
                    </div>



                                        <div class="col-9">
                      <div class="select-style-1">
                        <label>Year</label>
                        <div class="select-position">
                          <select name="year_id">

                            @foreach ( $years as $year )
                            <option value="{{ $year['id'] }}">{{ $year['year'] }}</option>
                            @endforeach

                          </select>
                        </div>
                      </div>
                      <!-- end select -->
                    </div>







                    <div class="col-6 ">
                      <div class="button-group d-flex justify-content-center flex-wrap">
                        <button class="main-btn primary-btn btn-hover w-100 text-center">
                        Add Student
                        </button>
                      </div>
                    </div>
                  </div>
                  <!-- end row -->
                </form>
              </div>


</div>


@endsection
