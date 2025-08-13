@include('includes.header')

<section class="custom-section container mt-5 mb-5" style="margin-top: 150px !important;">
    
    <h2 class="section-heading mt-5">Current Openings</h2>

    <div class="accordion mt-4" id="jobAccordion">
        @foreach ($data as $career)
            <div class="accordion-item card shadow-sm mb-3 p-2">
                <h2 class="accordion-header" id="heading{{ $career->id }}">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $career->id }}" aria-expanded="false" aria-controls="collapse{{ $career->id }}">
                        {{ $career->designation }}
                    </button>
                </h2>
                <div id="collapse{{ $career->id }}" class="accordion-collapse collapse" aria-labelledby="heading{{ $career->id }}" data-bs-parent="#jobAccordion">
                    <div class="accordion-body">
                        <p>{{ $career->description }}</p>
                        <a href="#applyForm" class="btn btn-sm btn-outline-primary mt-2">Apply Now</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

<!-- Experience Infinity / Resume Form -->
<section class="custom-section bg-light-blue mb-5" id="applyForm">
    <div class="container">
        <div class="bg-white p-5 rounded shadow">
            <h4 class="mb-4">Submit Resume</h4>
            <form method="POST" id="jobApplicationForm" enctype="multipart/form-data">
                @csrf
                <div class="row mb-3">
                    <div class="col-md-6">
                        <input type="text" name="name" class="form-control" placeholder="Name" required>
                    </div>
                    <div class="col-md-6">
                        <input type="email" name="email" class="form-control" placeholder="Email" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <input type="tel" name="phone" class="form-control" placeholder="+91" required>
                    </div>
                    <div class="col-md-6">
                        <input type="file" name="resume" class="form-control" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <select name="job" id="job" class="form-control" required>
                            <option value="">Choose Designation</option>
                            @foreach ($data as $career)
                                <option value="{{ $career->id }}">{{ $career->designation }}</option>
                            @endforeach
                        </select>                        
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="notice_period" class="form-control" placeholder="Notice Period">
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <input type="text" name="current_ctc" class="form-control" placeholder="Current CTC *" required>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="expected_ctc" class="form-control" placeholder="Expected CTC">
                    </div>
                </div>
                <div class="mb-3">
                    <textarea class="form-control" name="message" rows="3" placeholder="Tell Us. We Are Listening"></textarea>
                </div>
                <div class="row">
                    <button type="submit" class="btn btn-primary submit-btn">Submit</button>
                    <span id="appplicationStatus" style="color: green;"></span>
                </div>
            </form>
        </div>
    </div>
</section>

@include('includes.footer')
<script>

    $(document).on('submit', '#jobApplicationForm', function(e){
        e.preventDefault();

        let formData = new FormData(this);

        $.ajax({
            url:  @json(route('applyJob')),
            type: 'POST',                
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {

                if(response.status == true){                      
                    $('#jobApplicationForm')[0].reset();                    
                    $('#appplicationStatus').text(response.message);
                    setTimeout(function() {                        
                        window.location.href = @json(route('career_front'));
                    }, 3000);
                    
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
    
</script>