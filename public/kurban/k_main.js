 $.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf_token"]').attr('content')
    }
});

function submitForm(url, data, options = {}) {
    const isFormData = data instanceof FormData;
    const defaults = {
        method: 'POST',
        beforeSend: () => {},
        success: (response) => console.log('Success:', response),
        error: (xhr) => console.error('Error:', xhr),
        complete: () => {},
        contentType: isFormData ? false : 'application/x-www-form-urlencoded; charset=UTF-8',
        processData: !isFormData
    };

    const settings = { ...defaults, ...options };

    $.ajax({
        url: url,
        method: settings.method,
        data: data,
        contentType: settings.contentType,
        processData: settings.processData,
        beforeSend: settings.beforeSend,
        success: settings.success,
        error: settings.error,
        complete: settings.complete
    });
}

        

