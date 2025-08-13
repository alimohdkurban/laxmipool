<x-app-layout>
    @section('menu', 'category')
        
    <div class="card mb-3 full-vh">
        <div class="card-header">
          <div class="row flex-between-end mb-3">
            <div class="col-auto align-self-center">
              <h4 class="mb-0" data-anchor="data-anchor">Categories</h4>
            </div>          
            <div class="col-auto ms-auto">
              <div class="nav nav-pills nav-pills-falcon flex-grow-1" role="tablist">
                <a href="{{ route('category.create') }}" class="btn btn-primary btn-sm k-button"><i class="fas fa-plus text-white" style="color: white"></i> Add Category</a>
              </div>
            </div>
          </div>        
        </div>
        <div class="card-body">
          <div class="tab-content">
            <div class="tab-pane preview-tab-pane active" role="tabpanel" aria-labelledby="tab-dom-c04c07c7-5e27-4290-9e81-6d21af941869" id="dom-c04c07c7-5e27-4290-9e81-6d21af941869">
              <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item"><a class="nav-link active" id="all-vendors" data-bs-toggle="tab" href="#vendors-all" role="tab" aria-controls="vendors-all" aria-selected="true">All Categories </a></li>                
              </ul>
              <div class="tab-content border-top-0 p-3" id="myTabContent" style="border-color: var(--falcon-secondary-text-emphasis)">
                <div class="tab-pane fade show active" id="vendors-all" role="tabpanel" aria-labelledby="home-tab">
                  <div id="categoryTable" data-list='{"valueNames":["id", "name", "heading", "sub_heading"],"page":10,"pagination":true}'>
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
                            <th scope="col" class="text-900 sort name" data-sort="name" style="width: 20%">Name</th>
                            <th scope="col" class="text-900 sort heading" data-sort="heading">Heading</th>
                            <th scope="col" class="text-900 sort sub_heading" data-sort="sub_heading">Sub Heading</th>
                            <th scope="col">Image</th>                                                                                                    
                          </tr>
                        </thead>
                        <tbody class="list">                      
                          @foreach ($data as $category)
                          <tr class="hover-actions-trigger">
                            <td class="id">{{ $loop->iteration }}</td>
                            <td class="name"> {{$category->name}} </td>
                            <td class="heding"> {{$category->heading}} </td>
                            <td class="sub_heading">{{ \Illuminate\Support\Str::limit($category->sub_heading, 50) }} </td>                            
                            <td class="w-auto">
                              <div class="btn-group btn-group hover-actions end-25 me-4">
                                <a href="{{ route('category.edit', ['category'=> $category->id]) }}" class="btn btn-tertiary pe-2" type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit"><span class="fas fa-edit" style="color: var(--falcon-purple)"></span></a>
                                <a href="javascript:void(0);" onclick="myFunction({{$category->id}})" class="btn btn-tertiary pe-2" type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="Delete"><span class="fas fa-trash text-danger"></span></a>                                                            
                              </div>
                              @if(!empty($category->image)) <img src="{{ asset($category->image) }}" alt="{{$category->name}}" width="60px" height="60px" /> @endif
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
                            <button class="btn btn-sm btn-falcon-default me-1" type="button" title="Previous" data-list-pagination="prev">
                              <span class="fas fa-chevron-left"></span>
                            </button>                    
                            <ul class="pagination mb-0"></ul>
                            <button class="btn btn-sm btn-falcon-default ms-1" type="button" title="Next" data-list-pagination="next">
                              <span class="fas fa-chevron-right"> </span>
                            </button>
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
    
    @section('custom_script')
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
      
      <script>
        
        document.addEventListener('DOMContentLoaded', function () {            
          var vendorsTable = new List('categoryTable', {
            valueNames: ['id', 'name', 'heading', 'sub_heading'],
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
        
        $(document).ready(function(){
    
          $('#add_category_form').on('submit', function(e){
            e.preventDefault();
    
            let url = "{{ route('category.store') }}";
            let formData = new FormData(this);
            let button_id = 'save_changes';
            let modal_id = 'category-modal';
    
            submit_form_data(url, formData, button_id, modal_id);
    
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
              text: "Do you want to delete this Category!",
              icon: 'warning',
              showCancelButton: true,
              confirmButtonText: 'Yes, delete it!',
              cancelButtonText: 'No, cancel!',
              reverseButtons: true
          }).then((result) => {
              if (result.isConfirmed) {
                  $.ajax({
                      url: "{{route('category.delete')}}",
                      method: "POST",
                      data: {
                          id: id,
                          _token: '{{ csrf_token() }}'
                      },
                      success: function(response) {
    
                        if(response.status == true){
                          swalWithBootstrapButtons.fire(
                              'Deleted!',
                              'Category has been deleted.',
                              'success'
                          ).then(function() {
                              window.location.reload();
                          });
                        }else{
                          swalWithBootstrapButtons.fire(
                              'Failed!',
                              'Category is safe.',
                              'failed'
                          );
                        }
    
                      }
                  });
              } else if (result.dismiss === Swal.DismissReason.cancel) {
                  swalWithBootstrapButtons.fire(
                      'Cancelled',
                      'Your Category is safe :)',
                      'error'
                  );
              }
          });
        }
    
        function editFunction(id, name, description, show){
          $('#id').val(id);
          $('#category-name').val(name);
          $('#description-text').val(description);
          let modal = $('#category-modal')
          if(show == 1 || show === true){
            modal.find('#flexSwitchCheckDefault').prop('checked', true);
          }else{
            modal.find('#flexSwitchCheckDefault').prop('checked', false);
          }      
        }
    
      </script>
        
    @endsection
    
    </x-app-layout>