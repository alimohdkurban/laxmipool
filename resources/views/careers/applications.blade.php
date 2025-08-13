<x-app-layout>
    @section('menu', 'job-application')
        
    <div class="card mb-3 full-vh">
        <div class="card-header">
          <div class="row flex-between-end mb-3">
            <div class="col-auto align-self-center">
              <h4 class="mb-0" data-anchor="data-anchor">Job Applications</h4>
            </div>                      
          </div>        
        </div>
        <div class="card-body">
          <div class="tab-content">
            <div class="tab-pane preview-tab-pane active" role="tabpanel" aria-labelledby="tab-dom-c04c07c7-5e27-4290-9e81-6d21af941869" id="dom-c04c07c7-5e27-4290-9e81-6d21af941869">
              <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item"><a class="nav-link active" id="all-vendors" data-bs-toggle="tab" href="#vendors-all" role="tab" aria-controls="vendors-all" aria-selected="true">Applications </a></li>                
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
                            <th scope="col" class="text-900 sort name" data-sort="name">Name</th>   
                            <th scope="col" class="text-900 sort description" data-sort="description">Email</th>   
                            <th scope="col" class="text-900 sort description" data-sort="description">Phone</th>   
                            <th scope="col" class="text-900 sort description" data-sort="description">Notice Period</th>   
                            <th scope="col" class="text-900 sort description" data-sort="description">Current CTC</th>   
                            <th scope="col" class="text-900 sort description" data-sort="description">Expected CTC</th>                                
                            <th>Action</th>                                                                                                                                                    
                          </tr>
                        </thead>
                        <tbody class="list">                      
                          @foreach ($data as $application)
                          <tr class="hover-actions-trigger">
                            <td class="id">{{ $loop->iteration }}</td>
                            <td class="name"> {{$application->job->designation ?? ''}} </td> 
                            <td class="name"> {{$application->name ?? ''}} </td> 
                            <td class="name"> {{$application->email ?? ''}} </td> 
                            <td class="name"> {{$application->phone ?? ''}} </td>                             
                            <td class="name"> {{$application->notice_period ?? ''}} </td> 
                            <td class="name"> {{$application->current_ctc ?? ''}} </td>                            
                            <td class="name"> {{$application->expected_ctc ?? ''}} </td>                                                                                                              
                            <td class="w-auto">
                                <div class="btn-group btn-group hover-actions end-25 me-4">
                                    <a href="{{ asset($application->resume) }}" target="_blank" class="btn btn-tertiary pe-2">
                                        <span class="fas fa-download" style="color: var(--falcon-purple)"></span>
                                    </a>

                                    <a href="javascript:void(0);" onclick="myFunction({{$application->id}})" class="btn btn-tertiary pe-2" title="Delete"><span class="fas fa-trash text-danger"></span></a>                                                            
                                </div>
                                {{$application->message ?? ''}}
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
              text: "Do you want to delete this Job Application!",
              icon: 'warning',
              showCancelButton: true,
              confirmButtonText: 'Yes, delete it!',
              cancelButtonText: 'No, cancel!',
              reverseButtons: true
          }).then((result) => {
              if (result.isConfirmed) {
                  $.ajax({
                      url: "{{route('career.delete_application')}}",
                      method: "POST",
                      data: {
                          id: id,
                          _token: '{{ csrf_token() }}'
                      },
                      success: function(response) {
    
                        if(response.status == true){
                          swalWithBootstrapButtons.fire(
                              'Deleted!',
                              'Application has been deleted.',
                              'success'
                          ).then(function() {
                              window.location.reload();
                          });
                        }else{
                          swalWithBootstrapButtons.fire(
                              'Failed!',
                              'Application is safe.',
                              'failed'
                          );
                        }
    
                      }
                  });
              } else if (result.dismiss === Swal.DismissReason.cancel) {
                  swalWithBootstrapButtons.fire(
                      'Cancelled',
                      'Your Application is safe :)',
                      'error'
                  );
              }
          });
        }        

      </script>
        
    @endsection
    
</x-app-layout>