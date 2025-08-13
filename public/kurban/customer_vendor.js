window.billing_pincode = billing_pincode;
window.shipping_pincode = shipping_pincode;
window.fetch_gstin_details = fetch_gstin_details;
window.error_modal_pincode = error_modal_pincode;
window.deleteShipping = deleteShipping;
window.fetch_modal_shipping_data = fetch_modal_shipping_data;
window.updateShipping_form_submit = updateShipping_form_submit;
window.submit_form_data = submit_form_data;

$(document).ready(function(){

    $('#shipping-address-tab').on('click', function(){
        $('#shipping-address-card').css('display', 'block');
      });
      $('#shipping-address-close').on('click', function(){
        $('#shipping-address-card').css('display', 'none');
      });

      $('#bank-details-tab').on('click', function(){
        $('#bank-details-card').css('display', 'block');
      });
      $('#bank-details-close').on('click', function(){
        $('#bank-details-card').css('display', 'none');
      });

      $('#credit-info-tab').on('click', function(){
        $('#credit-info-card').css('display', 'block');
      });
      $('#credit-info-close').on('click', function(){
        $('#credit-info-card').css('display', 'none');
      });

      $('#other-info-tab').on('click', function(){
        $('#other-info-card').css('display', 'block');
      });
      $('#other-info-close').on('click', function(){
        $('#other-info-card').css('display', 'none');
      });
      
      $('#pay-tab').click(function(){
        $('#pay-tab').removeClass('btn-secondary').addClass('btn-primary');
        $('#receive-tab').addClass('btn-secondary').removeClass('btn-primary');
      });
      $('#receive-tab').click(function(){
        $('#pay-tab').removeClass('btn-primary').addClass('btn-secondary');
        $('#receive-tab').removeClass('btn-secondary').addClass('btn-primary');
      });

      $(".country_select").countrySelect({
        defaultStyling:"inside",
        defaultCountry:"in",                              
        
      });        

});

function fetch_gstin_details(gstin, url){
    submitForm(url, { gstin }, {
        beforeSend: () => $('#fetch_gstin_details').prop('disabled', true).text('Loading...'),
        success: (response) => console.log(response.status),
        complete: () => $('#fetch_gstin_details').prop('disabled', false).text('Fetch GSTIN Details'),
    });
}

function billing_pincode(url, pincode){    
    submitForm(url, { pincode }, {
        beforeSend: () => $('#billing_pincode').prop('disabled', true),
        success: (response) => {
            if(response.status == true){
            $('#billing_city').val(response.district);
            $('#billing_state').val(response.state_id).change();                      
            }
        },            
    });
}

function shipping_pincode(url, pincode){    
    submitForm(url, { pincode }, {
        beforeSend: () => $('#shipping_pincode').prop('disabled', true),
        success: (response) => {
            if(response.status == true){
            $('#shipping_city').val(response.district);
            $('#shipping_state').val(response.state_id).change();                      
            }
        },        
    });
}

function error_modal_pincode(url, pincode){
    submitForm(url, { pincode }, {
        beforeSend: () => $('#error-modal').prop('disabled', true),
        success: (response) => {
          if(response.status == true){
            $('#error-modal #shipping_city').val(response.district);
            $('#error-modal #shipping_state').val(response.state_id).change();                      
          }
        },
        complete: () => $('#error-modal').prop('disabled', false),
    });
}

function fetch_modal_shipping_data(url, id){
    submitForm(url, { id }, {                    
        success: (response) => {
            console.log(response);
            let modal = $('#error-modal');
            modal.find('#id').val(response.data.id);
            modal.find('#shipping_gstin').val(response.data.gst_number);
            modal.find('#shipping_address1').val(response.data.address1);
            modal.find('#shipping_address2').val(response.data.address2);
            modal.find('#shipping_city').val(response.data.city);
            modal.find('#shipping_pincode').val(response.data.pincode_id);
            modal.find('#shipping_state').val(response.data.state_id).change();
            modal.find('#shipping_country').val(response.data.country);
        },                    
    });
}

function deleteShipping(url, id, card){
    submitForm(url, {id}, {
        beforeSend: () => $(card).css('background-color', 'gray'),
        success: (response) => {
            if(response.status == true){
                toastr.warning(response.message, {
                    positionClass: 'bottom-center' 
                });
            }else{
                toastr.error(response.message, {
                    positionClass: 'bottom-center' 
                });
            }
            console.log(response);                        
        },
        complete: () => {
            $(card).fadeOut();                        
        },
    });
}

function updateShipping_form_submit(url, formData){
    submitForm(url, formData, {
        beforeSend: () => $('#save_changes').prop('disabled', true).text('Saving...'),
        success: (response) => {window.location.reload();},
        complete: () => {
            $('#save_changes').prop('disabled', false).text('Saved changes');
            $('#error-modal').modal('hide');
        },
    });
}

function submit_form_data(url, formData, button_id, modal_id){
  submitForm(url, formData, {
      beforeSend: () => $(button_id).prop('disabled', true).text('Saving...'),
      success: (response) => {
        window.location.reload();
        if(response.status == true){
          toastr.success(response.message);
          window.location.reload();
        }else{
          toastr.error(response.message);          
        }
      },
      complete: () => {
          $(button_id).prop('disabled', false).text('Saved changes');
          $(modal_id).modal('hide');
      },
  });
}