// Main JS Interactions
document.addEventListener('DOMContentLoaded', function() {
    // Auto-dismiss alert notifications after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            if (bsAlert) {
                bsAlert.close();
            }
        }, 5000);
    });

    // Image Upload Live Preview
    const fileInput = document.querySelector('input[type="file"]');
    if (fileInput) {
        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // If there's an image preview element, update it. Otherwise, create one.
                let previewContainer = document.getElementById('image-preview-container');
                if (!previewContainer) {
                    previewContainer = document.createElement('div');
                    previewContainer.id = 'image-preview-container';
                    previewContainer.className = 'mt-3 text-center';
                    fileInput.parentNode.appendChild(previewContainer);
                }
                
                const reader = new FileReader();
                reader.onload = function(event) {
                    previewContainer.innerHTML = `
                        <p class="text-secondary small fw-semibold mb-2">Selected Photo Preview:</p>
                        <img src="${event.target.result}" class="img-thumbnail" style="max-height: 200px; border-radius: 8px; object-fit: cover;">
                    `;
                };
                reader.readAsDataURL(file);
            }
        });
    }
});
