<x-app-layout>
    @section('menu', 'blog')
  
    <form id="blogForm" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="card mb-3">
          <div class="card-body ">
            <div class="row flex-between-center">
              <div class="col-md">
                <h5 class="mb-2 mb-md-0">Edit Blog</h5>
              </div>              
            </div>
          </div>
      </div>
  
      <div class="bg-body-tertiary"> 
        <div class="row">
          <div class="col-md-12">            
            <div class="card mb-4">                
              <div class="card-body">                
                
                  <div class="row gx-2">
  
                    <x-k-components-group :fields="[
                      [
                          'type' => 'input',
                          'id' => 'name',
                          'label' => 'Blog Name',
                          'name' => 'name',
                          'placeholder' => 'Enter name...',
                          'inputType' => 'text',
                          'attr' => 'required autofocus',                        
                          'wrapperClass' => 'col-md-12',
                          'value' => $blog->blog_name
                      ],                                                                                                                                                      
                    ]" />
                    
                    <div class="col-lg-6">    
                        <label for="file">Blog Image</label>                       
                        <input type="file" id="service_image" class="service-image">
                    </div>                        
                    
                    <div id="exampleEditor1" class="mt-3">
                        <textarea id="froala-editor" name="content">{{ $blog->content }} </textarea>
                    </div>

                    <div class="mt-3">
                      <x-k-components-group :fields="[
                        [
                            'type' => 'input',
                            'id' => 'meta_title',
                            'label' => 'SEO Title',
                            'name' => 'meta_title',
                            'placeholder' => 'Enter SEO Title...',
                            'inputType' => 'text',
                            'attr' => 'required autofocus',                        
                            'wrapperClass' => 'col-md-12',
                            'value' => $blog->meta_title
                        ],                                            
                        [
                            'type' => 'input',
                            'id' => 'meta_keywords',
                            'label' => 'Product SEO Keywords',
                            'name' => 'meta_keywords',
                            'placeholder' => 'Enter keywords , saparated',                        
                            'error' => '',
                            'inputType' => 'text',                                  
                            'attr' => 'autofocus',
                            'wrapperClass' => 'col-md-12',
                            'value' => $blog->meta_keyword
                        ],
                        [
                            'type' => 'input',
                            'id' => 'meta_description',
                            'label' => 'Product SEO description',
                            'name' => 'meta_description',
                            'placeholder' => 'Enter SEO description',                        
                            'error' => '',
                            'inputType' => 'text',                                  
                            'attr' => 'autofocus',
                            'wrapperClass' => 'col-md-12',
                            'value' => $blog->meta_description
                        ],  
                                                                                                          
                      ]" />
                    </div>
                                    
                  </div>
                
              </div>
            </div>                
          </div> 
          
        </div>                      
  
      </div>
  
      <div class="card mt-3">
          <div class="card-body">
            <div class="row justify-content-between align-items-center">
              <div class="col-md">
                {{-- <h5 class="mb-2 mb-md-0">Nice Job! You're almost done</h5> --}}
              </div>
              <div class="col-auto">
                  <button class="btn btn-primary me-2">Save</button>
                  <a class="btn btn-falcon-primary" href="{{route('blog.index')}}">Cancel </a>
              </div>
            </div>
          </div>
      </div>
    </form>
  
      @section('custom_script')
        <script src="https://unpkg.com/filepond/dist/filepond.min.js"></script>
        <script src="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.min.js"></script>
        <script src="https://unpkg.com/jquery-filepond/filepond.jquery.js"></script>
        <script src="https://unpkg.com/filepond-plugin-file-validate-size/dist/filepond-plugin-file-validate-size.min.js"></script>
        <script src="https://unpkg.com/filepond-plugin-file-validate-type/dist/filepond-plugin-file-validate-type.min.js"></script>
      <script>
        FilePond.registerPlugin(FilePondPluginImagePreview, FilePondPluginFileValidateSize, FilePondPluginFileValidateType);
        const pond = FilePond.create(document.querySelector("#service_image"), {
            allowMultiple: true,
            maxFiles: 5, // Maximum number of files
            maxFileSize: '3MB',
            acceptedFileTypes: ['image/png', 'image/jpeg', 'image/jpg'],
        });

        new FroalaEditor('textarea#froala-editor');

        const existingImages = "{{ $blog->image }}".split(',').map(filePath => filePath.trim());    
        existingImages.forEach((filePath) => {
            if (filePath) {
                const correctFilePath = window.location.origin + '/' + filePath.replace("/service-and-packages/edit", "");

                fetch(correctFilePath) 
                    .then(response => response.blob()) 
                    .then(blob => {
                        const fileName = correctFilePath.split('/').pop();
                        const file = new File([blob], fileName, {
                            type: blob.type
                        });

                        pond.addFile(file); 
                    })
                    .catch(error => console.error("Error loading file:", error));
            }
        });

        $('#blogForm').on('submit', function(e) {
            e.preventDefault();

            var formData = new FormData(this);
            const files = pond.getFiles();

            if (files.length > 0) {
                formData.append('image', files[0].file);
            }

            let url= '{{ route("blog.update", ["blog"=>$blog->id]) }}';

            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,                
                success: function(response) {
                    if(response.status == true){                      
                      $('#blogForm')[0].reset();
                      toastr.success(response.message);
                      window.location.href = "{{ route('blog.index') }}";
                      
                    }else if(response.status == false){
                      toastr.error(respons.message);
                    }
                },
                error: function(xhr) {
                    alert('Something went wrong!');
                    console.log(xhr.responseText);
                }
            });
        });
      </script>
     
      @endsection
  </x-app-layout>