<x-app-layout>
    @section('menu', 'careers')
        
    <div class="card mb-3 full-vh">
        <div class="card-header">
          <div class="row flex-between-end mb-3">
            <div class="col-auto align-self-center">
              <h4 class="mb-0" data-anchor="data-anchor">Career</h4>
            </div>          
            <div class="col-auto ms-auto">
              <div class="nav nav-pills nav-pills-falcon flex-grow-1" role="tablist">
                <button type="button" class="btn btn-primary btn-sm k-button" data-bs-toggle="modal" data-bs-target="#error-modal"><i class="fas fa-plus text-white" style="color: white"></i> Add Job</button>
              </div>
            </div>
          </div>        
        </div>
        <div class="card-body">
          <div class="tab-content">
            <div class="tab-pane preview-tab-pane active" role="tabpanel" aria-labelledby="tab-dom-c04c07c7-5e27-4290-9e81-6d21af941869" id="dom-c04c07c7-5e27-4290-9e81-6d21af941869">
              <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item"><a class="nav-link active" id="all-vendors" data-bs-toggle="tab" href="#vendors-all" role="tab" aria-controls="vendors-all" aria-selected="true">All Jobs </a></li>                
              </ul>
              <div class="tab-content border-top-0 p-3" id="myTabContent" style="border-color: var(--falcon-secondary-text-emphasis)">
                <div class="tab-pane fade show active" id="vendors-all" role="tabpanel" aria-labelledby="home-tab">
                  <div id="categoryTable" data-list='{"valueNames":["id", "designation","description"],"page":5,"pagination":true}'>
                    <div class="row justify-content-between g-0">
                      <div class="col-auto col-sm-3 mb-3">
                        <div class="row d-flex justify-content-start">
                          <div class="col-md-5">
                            <select id="itemsPerPage" class="form-select form-select-sm">
                              <option value="10" selected>10</option>
                              <option value="20">20</option>
                              <option value="50">50</option>
                            </select>
                          </div>
                          <div class="col-md-7" style="padding: 0;">
                            <p>entries per page</p>
                          </div>
                        </div>
                      </div>
                      <div class="col-auto col-sm-5 mb-3">
                        <form>
                          <div class="input-group">
                            <input class="form-control form-control-sm shadow-none search" type="search" placeholder="Search..." aria-label="search" />
                            <div class="input-group-text bg-transparent"><span class="fa fa-search fs-10 text-600"></span></div>
                          </div>
                        </form>
                      </div>                    
                    </div>
                    <div class="table-responsive scrollbar" style="border-radius:10px;">
                      <table class="table table-hover fs-10 mb-0" id="">
                        <thead class="bg-200">
                          <tr>
                            <th scope="col" class="text-900 sort id" data-sort="id">#</th>
                            <th scope="col" class="text-900 sort name" data-sort="name" style="width: 20%">Designation</th>
                            <th scope="col" class="text-900 sort description" data-sort="description">Description</th>   
                            <th>Action</th>                                                                                                                                                    
                          </tr>
                        </thead>
                        <tbody class="list">                      
                          @foreach ($data as $career)
                          <tr class="hover-actions-trigger">
                            <td class="id">{{ $loop->iteration }}</td>
                            <td class="name"> {{$career->designation}} </td>                            
                            <td class="description">                                
                               {{ $career->description }}
                            </td>                            
                            <td class="w-auto">
                                <div class="btn-group btn-group hover-actions end-25 me-4">
                                    <button type="button" class="btn btn-tertiary pe-2" onclick="editJob({{$career->id}})" type="button" data-bs-toggle="modal" data-bs-target="#error-modal" title="Edit">
                                        <span class="fas fa-edit" style="color: var(--falcon-purple)"></span>
                                    </button>
                                    <a href="javascript:void(0);" onclick="myFunction({{$career->id}})" class="btn btn-tertiary pe-2" title="Delete"><span class="fas fa-trash text-danger"></span></a>                                                            
                                </div>
                                {{ $career->status == 1 ? 'Active' : 'Inactive' }} 
                            </td>                                                                           
                          </tr>                         
                          @endforeach                        
                                                                          
                        </tbody>
                      </table>
                    </div>  
                    <div class="mt-3">
                      <div class="row">                    
                        <div class="col-md-12">
                          <div class="d-flex justify-content-end">
                            <button class="btn btn-sm btn-falcon-default me-1" type="button" title="Previous" data-list-pagination="prev"><span class="fas fa-chevron-left"></span></button>                    
                            <ul class="pagination mb-0"></ul><button class="btn btn-sm btn-falcon-default ms-1" type="button" title="Next" data-list-pagination="next"><span class="fas fa-chevron-right"> </span></button>
                          </div>                        
                        </div>
                      </div>
                    </div>              
                  </div>                
                </div>                             
              </div>
            </div>
            
          </div>
        </div>
    </div>
    
    <div class="modal fade" id="error-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 500px">
            <div class="modal-content position-relative">
            <div class="position-absolute top-0 end-0 mt-2 me-2 z-1">
                <button class="btn-close btn btn-sm btn-circle d-flex flex-center transition-base" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" id="addJobForm">
                @csrf
                <input type="hidden" name="id" id="jobId" value="">
                <div class="modal-body p-0">
                    <div class="rounded-top-3 py-3 ps-4 pe-6 bg-body-tertiary">
                    <h4 class="mb-1" id="modalExampleDemoLabel">Job </h4>
                    </div>
                    <div class="p-4 pb-0">
                    
                        <div class="mb-3">
                            <label class="col-form-label" for="recipient-name">Designation:</label>
                            <input name="designation" class="form-control" id="designation" type="text" placeholder="Job title" />
                        </div>
                        <div class="mb-3">
                            <label class="col-form-label" for="message-text">Description</label>
                            <textarea name="description" id="description" class="form-control" placeholder="add short description"></textarea>
                        </div> 
                        <div class="mb-3">
                            <label class="col-form-label" for="message-text">Status</label>
                            <select name="status" id="status" class="form-control">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>                        
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" type="button">Save </button>
                </div>
            </form>
            </div>
        </div>
    </div>

    
@section('custom_script')
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
      
      <script>
        
        document.addEventListener('DOMContentLoaded', function () {            
          var vendorsTable = new List('categoryTable', {
            valueNames: ['id', 'name', 'description', 'show'],
            page: 10, 
            pagination: true,
          });
      
          const itemsPerPageSelect = document.getElementById('itemsPerPage');
          itemsPerPageSelect.addEventListener('change', function (e) {
            const selectedValue = parseInt(e.target.value, 10);
            vendorsTable.page = selectedValue;
    
            vendorsTable.update();
          });
        });            
    
        function myFunction(id) {
          const swalWithBootstrapButtons = Swal.mixin({
              customClass: {
                  confirmButton: 'btn btn-success m-2',
                  cancelButton: 'btn btn-danger'
              },
              buttonsStyling: false
          });
    
          swalWithBootstrapButtons.fire({
              title: 'Are you sure?',
              text: "Do you want to delete this Job Opening!",
              icon: 'warning',
              showCancelButton: true,
              confirmButtonText: 'Yes, delete it!',
              cancelButtonText: 'No, cancel!',
              reverseButtons: true
          }).then((result) => {
              if (result.isConfirmed) {
                  $.ajax({
                      url: "{{route('career.delete')}}",
                      method: "POST",
                      data: {
                          id: id,
                          _token: '{{ csrf_token() }}'
                      },
                      success: function(response) {
    
                        if(response.status == true){
                          swalWithBootstrapButtons.fire(
                              'Deleted!',
                              'Job has been deleted.',
                              'success'
                          ).then(function() {
                              window.location.reload();
                          });
                        }else{
                          swalWithBootstrapButtons.fire(
                              'Failed!',
                              'Job is safe.',
                              'failed'
                          );
                        }
    
                      }
                  });
              } else if (result.dismiss === Swal.DismissReason.cancel) {
                  swalWithBootstrapButtons.fire(
                      'Cancelled',
                      'Your Job is safe :)',
                      'error'
                  );
              }
          });
        }    
    
        $(document).on('submit', '#addJobForm', function(e){
            e.preventDefault();

            let formData = new FormData(this);

            $.ajax({
                url: "{{ route('career.store')}}", 
                type: 'POST',                
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {

                    if(response.status == true){                      
                      $('#addJobForm')[0].reset();
                      toastr.success(response.message);
                      window.location.href = "{{ route('career') }}";
                      
                    }else if(response.status == false){
                      toastr.error(response.message);
                    }
                
                },
                error: function(xhr, status, error) {
                    alert('Something went wrong!');
                    console.log(xhr.responseText);
                }
            });

        });

        function editJob(id){
            $.ajax({
                url: @json(route('career.edit')), 
                type: 'GET',                
                data: { id: id },             
                success: function(response) {

                    if(response.status == true){                      
                     $('#jobId').val(response.data.id);                      
                     $('#designation').val(response.data.designation);
                     $('#description').val(response.data.description);
                     $('#status').val(response.data.status).change();
                      
                    }else if(response.status == false){
                      toastr.error(response.message);
                    }
                
                },
                error: function(xhr, status, error) {
                    alert('Something went wrong!');
                    console.log(xhr.responseText);
                }
            });
        }

      </script>
        
    @endsection
    
</x-app-layout>