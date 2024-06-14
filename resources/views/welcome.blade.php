<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signature Pad</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        #signature-pad {
            border: 1px solid #ced4da;
            border-radius: 4px;
            height: 300px;
            cursor: crosshair;
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <h2>Signature Pad</h2>
        <div class="row">
            <div class="col-md-8">
                <canvas id="signature-pad" class="w-100"></canvas>
            </div>
            <div class="col-md-4">
                <button id="clear" class="btn btn-warning">Clear</button>
                <button id="save" class="btn btn-success">Save</button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const canvas = document.getElementById('signature-pad');
            const signaturePad = new SignaturePad(canvas);
            const clearButton = document.getElementById('clear');
            const saveButton = document.getElementById('save');

            clearButton.addEventListener('click', function() {
                signaturePad.clear();
            });

            saveButton.addEventListener('click', function() {
                if (signaturePad.isEmpty()) {
                    alert('Please provide a signature first.');
                } else {
                    const data = signaturePad.toDataURL('image/png');
                    fetch('save_signature.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({
                                image: data
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            alert('Signature saved successfully!');
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('An error occurred while saving the signature.');
                        });
                }
            });

            // Resize canvas to fit its container
            function resizeCanvas() {
                const ratio = Math.max(window.devicePixelRatio || 1, 1);
                canvas.width = canvas.offsetWidth * ratio;
                canvas.height = canvas.offsetHeight * ratio;
                canvas.getContext('2d').scale(ratio, ratio);
                signaturePad.clear(); // Otherwise isEmpty() might return incorrect value
            }

            window.addEventListener('resize', resizeCanvas);
            resizeCanvas();
        });
    </script>
</body>

</html>
