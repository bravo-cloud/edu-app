@extends('dashboard.layout.main')



@section('body')




<div class="container-fluid page-body-wrapper full-page-wrapper ">



<table class="table w-100">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">name</th>
      <th scope="col">email</th>
      <th scope="col">phone</th>
      <th scope="col">message</th>
      <th scope="col">view</th>

      <th> delete </th>
    </tr>
  </thead>
  <tbody>



    @foreach ( $messages as $key=>$value )

    <tr>
      <td scope="col">{{ ++$key }}</td>
      <td scope="col">{{ $value->name }}</td>
      <td scope="col">{{ $value->email }} </td>
      <td scope="col">{{ $value->phone }}</td>
      <td scope="col">

        <!-- Button trigger modal -->
<button type="button" id_attr = {{ $value->id }} class="btn btn-primary view_ms" data-bs-toggle="modal" data-bs-target="#exampleModal{{ $key }}">
    View Message
</button>

<!-- Modal -->
<div class="modal fade" id="exampleModal{{ $key }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title text-dark" id="exampleModalLabel">Message from {{ $value->name }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-dark fs-5">
       {{ $value->message }}
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <a class="btn btn-danger" href="">Delete</a>
      </div>
    </div>
  </div>
</div>



      </td>
      <td class="td" scope="col">{{ ($value->view == '0')?"unseen":"seen" }}</td>
      <td>
        <a href="" class="btn btn-danger" >delete</a>
      </td>
    </tr>

    @endforeach



  </tbody>
</table>


</div>











@endsection
