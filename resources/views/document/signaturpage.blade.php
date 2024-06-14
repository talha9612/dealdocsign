<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CocoSign Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/document.css') }}">
    <style>
        .field-value{
            cursor: all-scroll;
        }

        .input-wrapper {
            position: relative;
            display: inline-block;
        }

        .input-wrapper:hover .close-btn {
            display: block;
        }

        .close-btn {
            position: absolute;
            right: 0;
            font-size: 10px;
            margin-top: -30px;
            cursor: pointer;
            display: none;
        }

        .close-btn::before {
            content: "\2716";
            color: black;
        }

        .close-btn:hover::before {
            color: red;
        }

        #signature-pad {
            border: 1px solid #ced4da;
            border-radius: 4px;
            height: 300px;
            cursor: crosshair;
        }

        .signature-container {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
        }

        .left-section {
            width: 45%;
        }

        .right-section {
            width: 45%;
            background-color: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        }

        .right-section>div {
            margin-bottom: 10px;
        }

        .right-section label {
            font-weight: bold;
        }

        .signature-input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 16px;
            margin-top: 4px;
        }

        #apply-design,
        #clear-design {
            display: block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        #apply-design:hover,
        #clear-design:hover {
            background-color: #0056b3;
        }

        .error {
            border: 1px solid red;
        }

        .error-message {
            color: red;
            font-size: 0.8em;
        }

        .step3-fields-controls {
            width: 250px;
            float: right;
            background-color: #f0f0f0;
            padding: 10px;
            border-left: 1px solid #ddd;
        }

        .step3-fields-title {
            margin-top: 0;
        }

        .step3-fields-list {
            list-style: none;
            padding: 0;
        }

        .step3-field-btn {
            display: block;
            margin-bottom: 5px;
            cursor: pointer;
            background-color: #fff;
            border: 1px solid #ccc;
            padding: 5px 10px;
            border-radius: 3px;
        }

        .step3-field-btn.active {
            background-color: #007bff;
            color: #fff;
        }

        .step3-field-input {
            width: 100%;
            padding: 5px;
            box-sizing: border-box;
            margin-top: 5px;
        }

        .field-value {
            border: none;
            border-bottom: 1px solid #000;
            /* Add desired color for the border */
        }
    </style>
</head>

<body>
    <div class="signature-header">
        <div class="logo">DealDocSign</div>
        <div class="document-steps">
            <div class="document-step-indicator document-step-indicator-1 completed">1 Add Documents</div>
            <div class="document-step-indicator document-step-indicator-2">2 Add Recipients</div>
            <div class="document-step-indicator document-step-indicator-3">3 Add Fields</div>
            <div class="document-step-indicator document-step-indicator-4">4 Review & Send</div>
        </div>
        <div class="profile">
            <div class="user-info">Muhammad Rashid <i class="fas fa-user-circle"></i></div>
        </div>
    </div>
    <div class="document-container">
        <!-- Step 1: Add Documents -->
        <div class="document-step document-step-1 active">
            <div class="document-section document-section-1">
                <h2>Add Documents</h2>
                <form id="document-form-step-1" class="document-form-step-1">
                    <div class="document-upload-box">
                        <div class="document-template-dropdown">
                            <h3 for="document-template">Choose Template</h3>
                            <select id="document-template" class="document-template">
                                <option value="">Select template</option>
                                <option value="template1">Template 1</option>
                                <option value="template2">Template 2</option>
                            </select>
                        </div>
                        <div class="seprater">OR</div>
                        <h3>Upload Files</h3>
                        <div class="drop-image">
                            <p>Drop one or more files here or</p>
                            <input type="file" id="document-choose-file" class="document-choose-file-input" required>
                            <label for="document-choose-file" class="document-choose-file-label">Choose File</label>
                        </div>
                        <input type="text" class="document-file-name" id="document-file-name"
                            placeholder="No file chosen" readonly required>
                        <button type="button" class="document-next-btn ">Next</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Step 2: Add Recipients -->
        <div class="document-step document-step-2">
            <div class="document-section document-section-2">
                <div id="signature-popup" class="signature-popup">
                    <div class="popup-content">
                        <span class="close-btn">&times;</span>
                        <div class="signature-tabs">
                            <button class="tab-btn active" onclick="openTab(event, 'tab-typed')"><i
                                    class="fas fa-keyboard"></i> Typed</button>
                            <button class="tab-btn" onclick="openTab(event, 'tab-drawn')"><i
                                    class="fas fa-pencil-alt"></i> Drawn</button>
                            <button class="tab-btn" onclick="openTab(event, 'tab-uploaded')"><i
                                    class="fas fa-upload"></i> Uploaded</button>
                        </div>
                        <div id="tab-typed" class="tab-content" style="display: block;">
                            <p>Create Signature</p>
                            <form id="signature-form" method="POST" action="/saveyped-signature">
                                @csrf <!-- CSRF token for Laravel -->
                                <div class="signature-container">
                                    <div class="left-section">
                                        <div>
                                            <label for="user-name">Name:</label>
                                            <input type="text" id="user-name" name="user_name"
                                                class="signature-input">
                                        </div>
                                        <div id="signature-preview"></div>
                                    </div>
                                    <div class="right-section">
                                        <div>
                                            <label for="text-color">Text Color:</label>
                                            <input type="color" id="text-color" name="text_color"
                                                class="signature-input" value="#000000">
                                        </div>
                                        <div>
                                            <label for="font-style">Font Style:</label>
                                            <select id="font-style" name="font_style" class="signature-input">
                                                <option value="Times new roman">Times new roman</option>
                                                <option value="Kaushan Script, cursive">Kaushan Script</option>
                                                <option value="Luminari">Luminari</option>
                                                <option value="Trattatello">Trattatello</option>
                                                <!-- Add more cursive font options as needed -->
                                            </select>
                                        </div>
                                        <div>
                                            <label for="font-size">Font Size:</label>
                                            <input type="number" id="font-size" name="font_size"
                                                class="signature-input" min="1" max="100" value="72">
                                        </div>
                                        <div>
                                            <label for="slope">Slope:</label>
                                            <input type="range" id="slope" name="slope"
                                                class="signature-input" min="-20" max="20"
                                                value="0">
                                        </div>
                                        <input type="hidden" name="imageBase64" id="imageBase64">
                                    </div>
                                </div>
                                <button type="button" id="apply-design">Apply Design</button>
                                <button type="button" id="clear-design">Clear</button>
                                <button type="submit" id="save-signature">Save Signature</button>
                                <!-- Changed to type="submit" for form submission -->
                            </form>

                        </div>




                        <div id="tab-drawn" class="tab-content">
                            <p>Draw Signature</p>
                            <canvas id="signature-pad" width="500" height="300"></canvas>
                            <br>
                            <form id="document-form-step-4" class="document-form-step-4" action="/getsig"
                                method="POST">
                                @csrf
                                <!-- other form fields -->
                                <input type="hidden" id="signature-data-url" name="signature_data_url">
                                <button id="clear">Clear</button>
                                <button id="save" type="submit">Save</button>

                                <input type="hidden" id="signature-input">
                            </form>
                        </div>
                        <div id="tab-uploaded" class="tab-content">
                            <p>Upload Signature</p>
                        </div>
                    </div>
                </div>


                <h2>Add Recipients</h2>
                <form id="document-form-step-2" class="document-form-step-2">
                    <div class="document-recipients-box">
                        <a id="add-sign-btn" class="add-sign-btn text-info mb-5">I'm only the signer</a>
                        <br>
                        <div class="recpients-fields">
                            <div class="recp-field">
                                <input type="text" class="document-recipients-input" placeholder="Recipient Name"
                                    list="document-recipients-suggestions" name="resep_name">
                            </div>
                            <div class="recp-field">
                                <input type="email" class="document-recipients-email" placeholder="Recipient Email"
                                    required name="resep_email">
                            </div>
                            <div class="recp-field">
                                <select class="document-recipients-action">
                                    <option value="needs-to-sign">Needs to Sign</option>
                                </select>
                            </div>
                        </div>

                        <div class="document-recipients-add-box">
                            <button type="button" class="document-add-btn">+ Add Recipients</button>
                        </div>
                        <div class="document-recipients-order">
                            <label><input type="checkbox"> Set signing order</label>
                        </div>
                        <div class="document-controls">
                            <button type="button" class="document-prev-btn">Previous step</button>
                            <button type="button" class="document-next-btn">Next</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Step 3: Add Fields -->
        <div class="document-step document-step-3">
            <div class="document-section document-section-3">
                <h2 class="step3-title">Add Fields</h2>
                <form id="document-form-step-3" class="document-form-step-3">
                    <div class="document-fields-box step3-fields-box">
                        <div class="step3-fields-header">
                            <h3 class="step3-recipients-title">Recipients</h3>
                            <div class="step3-recipient">
                                <div class="step3-recipient-name">rashid</div>
                                <div class="step3-recipient-email">rashidali.ww.786@gmail.com</div>
                            </div>
                        </div>
                        <div class="step3-right-menu">
                            <div class="step3-fields-controls">
                                <h6>Add Fields</h6>
                                <div class="step3-fields-list">
                                    <div class="draggable-input" draggable="true" ondragstart="drag(event)"
                                        data-inputname="Name" data-inputtype="text">
                                        <input type="text" class="field-value" placeholder="Name">
                                    </div>
                                    <div class="draggable-input" draggable="true" ondragstart="drag(event)"
                                        data-inputname="Email" data-inputtype="email">
                                        <input type="email" class="field-value" placeholder="Email">
                                    </div>
                                    <div class="draggable-input" draggable="true" ondragstart="drag(event)"
                                        data-inputname="Company" data-inputtype="text">
                                        <input type="text" class="field-value" placeholder="Company">
                                    </div>
                                    <div class="draggable-input" draggable="true" ondragstart="drag(event)"
                                        data-inputname="Title" data-inputtype="text">
                                        <input type="text" class="field-value" placeholder="Title">
                                    </div>
                                    <div class="draggable-input" draggable="true" ondragstart="drag(event)"
                                        data-inputname="Address" data-inputtype="text">
                                        <input type="text" class="field-value" placeholder="Address">
                                    </div>
                                    <div class="draggable-input" draggable="true" ondragstart="drag(event)"
                                        data-inputname="Date" data-inputtype="date">
                                        <input type="date" class="field-value" placeholder="Date">
                                    </div>
                                    <div class="draggable-input" draggable="true" ondragstart="drag(event)"
                                        data-inputname="Text" data-inputtype="text">
                                        <input type="text" class="field-value" placeholder="Text">
                                    </div>
                                    <div class="draggable-input" draggable="true" ondragstart="drag(event)"
                                        data-inputname="Checkbox" data-inputtype="checkbox">
                                        <input type="checkbox" class="field-value">
                                    </div>
                                    <div class="draggable-input" draggable="true" ondragstart="drag(event)"
                                        data-inputname="Attachment" data-inputtype="url">
                                        <input type="url" class="field-value" placeholder="Attachment">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="step3-file-preview" id="dragged-elements-container">
                            <img id="chosen-file-image" src="#" alt="Selected File Preview"
                                ondrop="drop(event)" ondragover="allowDrop(event)">
                        </div>
                    </div>
                    <div class="document-controls step3-controls">
                        <button type="button" class="document-prev-btn step3-prev-btn">Previous step</button>
                        <button type="button" class="document-next-btn step3-next-btn">Next</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Step 4: Review & Send -->
        <div class="document-step document-step-4">
            <div class="document-section document-section-4">
                <h2 class="document-step-title">Review and Send</h2>
                <form id="document-form-step-4" class="document-form-step-4">
                    <div class="document-review-container">
                        <div class="document-message">
                            <label for="document-name" class="document-label">Document Name *</label>
                            <input type="text" id="document-name" class="document-input" required
                                name="document-name">
                            <span class="characters-remaining">Characters remaining: 72</span>
                        </div>
                        <div class="document-email-message">
                            <label for="email-message" class="document-label">Email Message (Optional)</label>
                            <textarea id="email-message" class="document-textarea" name="message"></textarea>
                            <span class="characters-remaining">Characters remaining: 512</span>
                        </div>
                        <div class="document-more-settings">
                            <a href="#" class="more-settings-link">More Setting ></a>
                        </div>
                        <div class="document-controls">
                            <button type="button" class="document-prev-btn">Previous step</button>
                            <button type="submit" class="document-send-btn">Send</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.11.338/pdf.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.min.js"></script>

    <script src="{{ asset('assets/js/app.js') }}"></script>

    <script>
        document.getElementById('document-choose-file').addEventListener('change', function(event) {
            console.log('File selected');
            const file = event.target.files[0];
            const reader = new FileReader();

            reader.onload = function(e) {
                const fileData = e.target.result;
                const fileType = getFileType(file.name);

                if (fileType === 'pdf') {
                    displayPDF(fileData);
                } else if (fileType === 'docx' || fileType === 'doc') {
                    alert(
                        'Word documents are not supported for direct display. You may need to convert them to PDF or use a document viewer.'
                    );
                } else {
                    displayImage(fileData);
                }
            };

            reader.readAsDataURL(file);
        });

        function getFileType(fileName) {
            const extension = fileName.split('.').pop().toLowerCase();
            return extension;
        }

        function displayPDF(pdfData) {
            const loadingTask = pdfjsLib.getDocument({
                data: atob(pdfData.split(',')[1])
            });

            loadingTask.promise.then(function(pdf) {
                pdf.getPage(1).then(function(page) {
                    const canvas = document.createElement('canvas');
                    const context = canvas.getContext('2d');
                    const viewport = page.getViewport({
                        scale: 1
                    });

                    canvas.height = viewport.height;
                    canvas.width = viewport.width;

                    const renderContext = {
                        canvasContext: context,
                        viewport: viewport
                    };
                    page.render(renderContext).promise.then(function() {
                        const chosenFileImage = document.getElementById('chosen-file-image');
                        chosenFileImage.src = canvas.toDataURL();
                    });
                });
            });
        }

        function displayImage(imageData) {
            const chosenFileImage = document.getElementById('chosen-file-image');
            chosenFileImage.src = imageData;
        }

        function allowDrop(event) {
            event.preventDefault();
        }

        function drag(event) {
            event.dataTransfer.setData("inputName", event.target.dataset.inputname);
            event.dataTransfer.setData("inputType", event.target.dataset.inputtype);
        }

        function drop(event) {
            event.preventDefault();
            var inputName = event.dataTransfer.getData("inputName");
            var inputType = event.dataTransfer.getData("inputType");

            var newInput = document.createElement('INPUT');
            newInput.type = inputType;
            newInput.className = 'field-value';
            newInput.placeholder = inputName;

            var inputWrapper = document.createElement('DIV');
            inputWrapper.className = 'input-wrapper';
            inputWrapper.appendChild(newInput);

            var closeBtn = document.createElement('SPAN');
            closeBtn.className = 'close-btn';
            closeBtn.onclick = function() {
                inputWrapper.parentNode.removeChild(inputWrapper);
            };
            inputWrapper.appendChild(closeBtn);

            inputWrapper.style.position = 'absolute';
            inputWrapper.style.left = event.clientX + 'px';
            inputWrapper.style.top = event.clientY + 'px';

            var draggedElementsContainer = document.getElementById('dragged-elements-container');
            draggedElementsContainer.appendChild(inputWrapper);

            makeDraggable(inputWrapper);
        }

        function makeDraggable(element) {
            var isDragging = false;
            var offsetX, offsetY;

            element.addEventListener('mousedown', function(e) {
                isDragging = true;
                offsetX = e.clientX - parseInt(element.style.left);
                offsetY = e.clientY - parseInt(element.style.top);
                document.addEventListener('mousemove', onMouseMove);
                document.addEventListener('mouseup', onMouseUp);
            });

            function onMouseMove(e) {
                if (isDragging) {
                    element.style.left = e.clientX - offsetX + 'px';
                    element.style.top = e.clientY - offsetY + 'px';
                }
            }

            function onMouseUp() {
                isDragging = false;
                document.removeEventListener('mousemove', onMouseMove);
                document.removeEventListener('mouseup', onMouseUp);
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            var inputWrappers = document.querySelectorAll('.input-wrapper');
            inputWrappers.forEach(makeDraggable);

            document.querySelector('.document-send-btn').addEventListener('click', function(event) {
                event.preventDefault();

                const formData = new FormData();
                const resepName = document.querySelector('input[name="resep_name"]').value;
                const resepEmail = document.querySelector('input[name="resep_email"]').value;
                const documentName = document.querySelector('input[name="document-name"]').value;
                const chosenFileImage = document.getElementById('chosen-file-image').src;
                const message = document.getElementById('email-message').value;

                formData.append('resep_name', resepName);
                formData.append('resep_email', resepEmail);
                formData.append('document_name', documentName);
                formData.append('chosen_file_image', chosenFileImage);
                formData.append('message', message);

                const draggableInputs = document.querySelectorAll(
                    '#dragged-elements-container .field-value');
                draggableInputs.forEach(input => {
                    formData.append('draggable_inputs[]', JSON.stringify({
                        type: input.type,
                        placeholder: input.placeholder,
                        value: input.value,
                        top: input.parentNode.style.top,
                        left: input.parentNode.style.left
                    }));
                });

                fetch('/testing', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .getAttribute('content')
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        console.log(data);
                    })
                    .catch(error => {
                        console.error('Error:', error);
                    });
            });
        });

        document.getElementById('add-sign-btn').onclick = function() {
            document.getElementById('signature-popup').style.display = 'block';
        }

        document.querySelector('.close-btn').onclick = function() {
            document.getElementById('signature-popup').style.display = 'none';
        }

        function openTab(evt, tabName) {
            var i, tabContent, tabBtns;

            tabContent = document.getElementsByClassName('tab-content');
            for (i = 0; i < tabContent.length; i++) {
                tabContent[i].style.display = 'none';
            }

            tabBtns = document.getElementsByClassName('tab-btn');
            for (i = 0; i < tabBtns.length; i++) {
                tabBtns[i].className = tabBtns[i].className.replace(' active', '');
            }

            document.getElementById(tabName).style.display = 'block';
            evt.currentTarget.className += ' active';
        }
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var canvas = document.getElementById('signature-pad');
            var context = canvas.getContext('2d');
            var isDrawing = false;
            var signatureDataUrl;

            function getMousePos(canvas, event) {
                var rect = canvas.getBoundingClientRect();
                return {
                    x: event.clientX - rect.left,
                    y: event.clientY - rect.top
                };
            }

            canvas.addEventListener('mousedown', function(event) {
                isDrawing = true;
                var pos = getMousePos(canvas, event);
                context.beginPath();
                context.moveTo(pos.x, pos.y);
            });

            canvas.addEventListener('mousemove', function(event) {
                if (isDrawing) {
                    var pos = getMousePos(canvas, event);
                    context.lineTo(pos.x, pos.y);
                    context.stroke();
                }
            });

            canvas.addEventListener('mouseup', function() {
                isDrawing = false;
                context.closePath();
            });

            canvas.addEventListener('mouseout', function() {
                isDrawing = false;
                context.closePath();
            });

            document.getElementById('clear').addEventListener('click', function() {
                context.clearRect(0, 0, canvas.width, canvas.height);
            });

            document.getElementById('save').addEventListener('click', function() {
                signatureDataUrl = canvas.toDataURL();
                document.getElementById('signature-data-url').value = signatureDataUrl;
                console.log('Signature saved as Data URL:', signatureDataUrl);
                alert('Signature saved!');
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var applyDesignBtn = document.getElementById('apply-design');
            var clearDesignBtn = document.getElementById('clear-design');
            var userNameInput = document.getElementById('user-name');
            var signaturePreview = document.getElementById('signature-preview');

            function updatePreview() {
                var userName = userNameInput.value.trim();
                if (userName === '') return;

                var textColor = document.getElementById('text-color').value;
                var fontValue = document.getElementById('font-style').value;
                var fontSize = document.getElementById('font-size').value;
                var slope = document.getElementById('slope').value;

                // Convert slope value to degrees
                var slopeInDegrees = parseInt(slope) + 'deg';

                // Apply the styles to the signature preview
                signaturePreview.innerHTML = '<span style="color:' + textColor + '; font:' + fontSize + 'px ' +
                    fontValue + '; transform: rotate(' + slopeInDegrees + ');">' + userName + '</span>';
            }

            applyDesignBtn.addEventListener('click', updatePreview);

            userNameInput.addEventListener('input', function() {
                updatePreview();
            });

            clearDesignBtn.addEventListener('click', function() {
                // Clear signature preview
                signaturePreview.innerHTML = '';
            });

            // Update preview when font size or style changes
            var fontInputs = document.querySelectorAll('.signature-input:not(#user-name)');
            fontInputs.forEach(function(input) {
                input.addEventListener('input', updatePreview);
            });

            $('#apply-design').on('click', function() {
                html2canvas($('#signature-preview')[0]).then(function(canvas) {
                    var imageData = canvas.toDataURL(); // Base64-encoded image data
                    $('#imageBase64').val(imageData); // Set the value of the hidden input

                    // Debugging logs
                    console.log('Image data:', imageData);
                    console.log('Hidden input value:', $('#imageBase64').val());

                    // Optionally, submit the form here or continue debugging
                    // $('#signature-form').submit();
                });
            });


        });
        $(document).ready(function() {
            // Function to capture signature-preview as an image
            function captureSignature() {
                html2canvas(document.getElementById('signature-preview')).then(function(canvas) {
                    var imageData = canvas.toDataURL(); // Get the base64 encoded image data

                    // Set the captured image data to the hidden input field
                    $('#imageBase64').val(imageData);
                });
            }

            // Apply Design button click event
            $('#apply-design').click(function() {
                // Code to apply design (e.g., update signature-preview)
                // Example: Update signature-preview with applied design logic

                // Call captureSignature function after applying design
                captureSignature();
            });

            // Clear button click event
            $('#clear-design').click(function() {
                // Code to clear design (e.g., reset signature-preview)
                $('#signature-preview').empty(); // Example: Clear signature-preview

                // Clear image data from hidden input
                $('#imageBase64').val('');
            });

            // Form submission handling
            $('#signature-form').submit(function(event) {
                // Capture signature as image before form submission
                captureSignature();

                // Continue with form submission
                // Optionally, you can handle form submission via AJAX as well
            });
        });
        $(document).ready(function() {
            // Function to extract CSRF token from meta tag
            function getCSRFToken() {
                return $('meta[name="csrf-token"]').attr('content');
            }

            // When the Send button is clicked
            $('.document-send-btn').click(function() {
                // Initialize empty object to store all form data
                var formData = {};

                // Loop through each form section and serialize its data
                $('.document-form-step').each(function(index, element) {
                    $.merge(formData, $(this).serializeArray());
                });

                // Add CSRF token to the formData object
                formData._token = getCSRFToken();

                // Send AJAX POST request
                $.ajax({
                    type: 'POST',
                    url: '/testing',
                    headers: {
                        'X-CSRF-TOKEN': getCSRFToken() // Add CSRF token to headers
                    },
                    data: formData,
                    success: function(response) {
                        // Handle success response if needed
                        console.log('Form data submitted successfully:', response);
                    },
                    error: function(xhr, status, error) {
                        // Handle error response if needed
                        console.error('Error submitting form:', error);
                    }
                });
            });
        });
    </script>


</body>

</html>
