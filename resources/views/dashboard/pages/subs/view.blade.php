@extends('dashboard.layout.main')



@section('body')

<div class="d-flex gap-3">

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
                          <h6>Year name</h6>
                        </th>

                        <th>
                          <h6>Subject name</h6>
                        </th>

                        <th>
                          <h6>delete</h6>
                        </th>
                      </tr>
                      <!-- end table row-->
                    </thead>
                    <tbody>


                        @foreach ( $subs as $key=> $value )

                      <tr>
                        <td>
                          {{ ++$key }}
                        </td>
                        <td>
                          <p>{{ $value['year']['year'] }}</p>
                        </td>


                        <td>
                          <p>{{ $value['name'] }}</p>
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


<div class="col-lg-6">

              <div class="card-style ">
                <h6 class="mb-15">Add New Year</h6>
                <p class="text-sm mb-25">
                  Start creating the best possible user experience for you
                  customers.
                </p>
                <form action="{{ route('sub.store') }}"  method="post">
                    @csrf
                  <div class="row ">
                    <div class="col-12">
                      <div class="input-style-1">
                        <label> subject Name</label>
                        <input name="name" type="text" placeholder="Name" />
                      </div>
                    </div>



                      <div class="col-12">
                      <div class="input-style-1">
                        <label> Year Name</label>
                       <select name="year_id" id="">
                        @foreach ( $years as $year )
                        <option value="{{ $year['id'] }}">{{ $year['year'] }}</option>
                        @endforeach

                       </select>
                      </div>
                    </div>



                    <div class="col-6 ">
                      <div class="button-group d-flex justify-content-center flex-wrap">
                        <button class="main-btn primary-btn btn-hover w-100 text-center">
                        Add Year
                        </button>
                      </div>
                    </div>
                  </div>
                  <!-- end row -->
                </form>
              </div>


</div>


</div>


@endsection
