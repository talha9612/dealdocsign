document.addEventListener('DOMContentLoaded', function() {
    // Add event listener to file input
    document.getElementById('document-choose-file').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            if (file.type === 'application/pdf') {
                // Read the PDF file
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Render the PDF on a canvas
                    const pdfData = new Uint8Array(e.target.result);
                    pdfjsLib.getDocument({ data: pdfData }).promise.then(function(pdf) {
                        pdf.getPage(1).then(function(page) {
                            const scale = 1.5;
                            const viewport = page.getViewport({ scale: scale });

                            const canvas = document.createElement('canvas');
                            const context = canvas.getContext('2d');
                            canvas.height = viewport.height;
                            canvas.width = viewport.width;

                            const renderContext = {
                                canvasContext: context,
                                viewport: viewport
                            };

                            page.render(renderContext).promise.then(function() {
                                // Convert canvas to data URL
                                const img = document.getElementById('selected-file-preview');
                                img.src = canvas.toDataURL();
                            });
                        });
                    });
                };
                reader.readAsArrayBuffer(file);
            } else {
                // Handle other file types (e.g., images)
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.getElementById('selected-file-preview');
                    img.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        }
    });

    // Your other code...
});
