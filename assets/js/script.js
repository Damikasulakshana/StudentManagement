// Initialize tooltips
var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl)
});

// Auto-hide alerts
window.setTimeout(function() {
    $(".alert").fadeTo(500, 0).slideUp(500, function(){
        $(this).remove(); 
    });
}, 3000);

// Confirm delete
 $(document).on('click', '.confirm-delete', function(e) {
    e.preventDefault();
    const id = $(this).data('id');
    const url = $(this).attr('href');
    
    if (confirm('Are you sure you want to delete this item?')) {
        window.location.href = url;
    }
});