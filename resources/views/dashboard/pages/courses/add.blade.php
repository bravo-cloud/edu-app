@extends('dashboard.layout.main')


@section('body')


     <div class="card-style ">
                <h6 class="mb-15">Add New Course</h6>
                <p class="text-sm mb-25">
                  Start creating the best possible user experience for you
                  customers.
                </p>
                <form action="{{ route('course.store') }}" enctype="multipart/form-data"  method="post">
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
                        <label> description</label>
                        <input name="desc" type="text" placeholder="description" />
                      </div>
                    </div>


                    <div class="row ">
                    <div class="col-12">
                      <div class="input-style-1">
                        <label> price</label>
                        <input name="price" type="text" placeholder="price" />
                      </div>
                    </div>





                                                          <div class="row ">
                    <div class="col-12">
                      <div class="input-style-1">
                        <label> Image</label>
                        <input name="img" type="file" placeholder="Name" />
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
