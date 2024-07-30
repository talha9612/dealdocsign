<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ env('APP_NAME') }} - Self Signature</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/document.css') }}">
</head>

<body class="self-sign">
    <div class="loader" style="display: none;"></div>
    <div class="signature-header">
        <div class="logo">DealDocSign</div>
        <div class="document-steps">
            <div class="document-step-indicator document-step-indicator-1 completed">1 Add Documents</div>
            <div class="document-step-indicator document-step-indicator-2">2 Add Fields</div>
            <div class="document-step-indicator document-step-indicator-3">3 Review & Send</div>
        </div>
        <div class="profile">
            <div class="user-info">{{ Auth::user()->username }} <i class="fas fa-user-circle"></i></div>
        </div>
    </div>
    <div id="signature-popup" class="signature-popup" style="display:none;">
        <span class="close-btn btn-success"></span>
        <div class="popup-content scrollable-content">
            <h3>Choose Signatures</h3>
            <div class="signature-tabs">
                <button class="tab-btn active" onclick="openTab(event, 'tab-typed')"><i class="fas fa-keyboard"></i>
                    Typed</button>
                <button class="tab-btn" onclick="openTab(event, 'tab-drawn')"><i class="fas fa-pencil-alt"></i>
                    Drawn</button>
                <button class="tab-btn" onclick="openTab(event, 'tab-uploaded')"><i class="fas fa-upload"></i>
                    Uploaded</button>
                <span
                    style="margin-left: 200px; margin-top: 20px; cursor: pointer; position: absolute;right: 10px;  top: -20px; font-size: 30px;"
                    onclick="closePopup()">&times;</span>
            </div>
            <div id="tab-typed" class="tab-content" style="display: block;">
                <div class="helloWorld" id="signature-listing" style="display: flex; flex-wrap: wrap;">
                    @include('ajax.singature-input')
                </div>
                <button id="create-new-signature-btn">Create new Signature</button>
                <button id="back-btn" style="display: none;">Back</button>
                <button id="save-signature-btns" style="float: right;" class="btn btn-primary">Sign
                    Now</button>


                <form id="signature-form" style="display: none;" enctype="multipart/form-data" method="POST"
                    action="/saveyped-signature" style="display: block;">
                    @csrf <!-- CSRF token for Laravel -->
                    <div class="signature-input-sign">
                        <label for="user-name">Name:</label>
                        <input type="text" id="user-name" name="user_name" class="signature-input">
                    </div>
                    <div class="signature-container">

                        <div class="left-section">

                            <div id="signature-preview" class="p-5 mt-5"></div>
                        </div>
                        <div class="right-section">
                            <div>
                                <label for="text-color">Text Color:</label>
                                <input type="color" id="text-color" name="text_color" class="signature-input"
                                    value="#000000">
                            </div>
                            <div>
                                <label for="font-style">Font Style:</label>
                                <select id="font-style" name="font_style" class="signature-input">
                                    <option value="Times New Roman">Times New Roman</option>
                                    <option value="Kaushan Script, cursive">Kaushan Script</option>
                                    <option value="Luminari">Luminari</option>
                                    <option value="Trattatello">Trattatello</option>
                                    <!-- Add more cursive font options as needed -->
                                </select>
                            </div>
                            <div>
                                <label for="font-size">Font Size:</label>
                                <input type="number" id="font-size" name="font_size" class="signature-input"
                                    min="1" max="100" value="72">
                            </div>
                            <div>
                                <label for="slope">Slope:</label>
                                <input type="range" id="slope" name="slope" class="signature-input"
                                    min="-20" max="20" value="0">
                            </div>
                            <input type="hidden" name="imageBase64" id="imageBase64">
                        </div>
                    </div>
                    <div class="bottom-btns">
                        <button type="submit" id="apply-design">Submit</button>
                        <button type="button" id="clear-design">Clear</button>
                    </div>

                </form>

            </div>

            <div id="tab-drawn" class="tab-content">
                <p>Draw Signature</p>
                <div id="signature-preview" class="p-5">
                    {{-- @if (Auth::user()->drawn_sig)
                        <img src="{{ asset('signatures/' . Auth::user()->drawn_sig) }}" alt="Signature Preview"
                            class="img-fluid mt-5 pt-5" id="signature-image">
                        <a href="#" id="create-new-signature-link" class="mt-3 d-block">Create New </a>
                    @endif --}}
                    <div>
                        <div style="display: flex; flex-wrap: wrap;" id="signature-list" class="signature-print">
                            @include('ajax.create-signature')
                        </div>

                        <button id="create-new-signature-button">Create New Signature</button>
                        <button id="back-button" style="display: none;">Back</button>

                        <canvas id="signature-pad" width="500" height="300" style="display: none;"></canvas>

                        <form id="document-form-step-4" class="document-form-step-4" action="/getsig" method="POST"
                            style="display: none;">
                            @csrf
                            <!-- other form fields -->
                            <input type="hidden" id="signature-data-url" name="signature_data_url">
                            <button id="clear" class="btn btn-primary"
                                style="display: none;">Clear</button>&nbsp;
                            <button id="save" class="btn btn-primary" type="submit"
                                style="display: none;">Save</button>
                            <input type="hidden" id="signature-input">
                        </form>

                        <button id="save-signature-btn" style="float: right;" class="btn btn-primary">Sign
                            Now</button>
                    </div>
                </div>
            </div>
            <div id="tab-uploaded" class="tab-content">
                <label>Upload Signature</label>
                <br><br>
                <div class="UploadSignature">
                    @include('ajax.upload-signature')
                </div>
                <button id="saved-signature-btns" style="float: right;" class="btn btn-primary">Sign
                    Now</button>
                <input type="file" name="upload_sig" class="field-value" id="upload_sig">
            </div>
        </div>
    </div>
    <div class="document-container">
        <!-- Step 1: Add Documents -->
        <div class="document-step document-step-1 active">
            <div class="document-section document-section-1">
                <h2>Add Documents</h2>
                <form id="document-form-step-1" class="document-form-step-1">
                    <div class="document-upload-box">
                        {{-- <div class="document-template-dropdown">
                            <h3 for="document-template">Choose Template</h3>
                            <select id="document-template" class="document-template">
                                <option value="">Select template</option>
                                <option value="template1">Template 1</option>
                                <option value="template2">Template 2</option>
                            </select>
                        </div>
                        <div class="seprater">OR</div> --}}
                        <h3>Upload Files</h3>
                        <div class="drop-image">
                            <p>Drop one or more files here or</p>
                            <input type="file" id="document-choose-file" class="document-choose-file-input"
                                required>
                            <label for="document-choose-file" class="document-choose-file-label">Choose File</label>
                        </div>
                        <input type="text" class="document-file-name" id="document-file-name"
                            placeholder="No file chosen" readonly required>
                        <button type="button" class="document-next-btn ">Next</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Step 3: Add Fields -->
    <div class="document-step document-step-2">
        <div class="document-section document-section-3">
        </div>
        <form id="document-form-step-3" class="document-form-step-3">
            <div class="document-fields-box step3-fields-box">
                <div class="file-image-preview">


                    <div class="step3-file-preview" id="dragged-elements-container">
                        <img id="chosen-file-image" src="#" alt="Selected File Preview" ondrop="drop(event)"
                            ondragover="allowDrop(event)">
                    </div>
                </div>
                <div class="drag-fields-section">
                    <div class="step3-right-menu">
                        <div class="step3-fields-controls">
                            <h6>Add Fields</h6>
                            <div id="signature-input-area"></div>
                            <div class="step3-fields-list">
                                <div class="draggable-input" draggable="true" ondragstart="drag(event)"
                                    data-inputname="Name" data-inputtype="text">
                                    <input type="text" class="field-value" placeholder="Name">
                                </div>
                                <div class="draggable-input" draggable="true" ondragstart="drag(event)"
                                    data-inputname="Signature" data-inputtype="text">
                                    <input type="text" class="field-value" placeholder="Signature"
                                        id="">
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

                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="document-controls step3-controls">
                <button type="button" class="document-prev-btn step3-prev-btn">Previous step</button>
                <button type="button" class="document-next-btn step3-next-btn">Next</button>
            </div>
        </form>
    </div>
    <div class="document-container">
        <div class="document-step document-step-3 document-step-4">
            <h2 class="document-step-title">Review and Send</h2>
            <div class="document-section document-section-4">
                <div class="step4-head">
                    <p>Message to Recipients</p>
                    <button>Preview</button>
                </div>
                <form id="document-form-step-4" class="document-form-step-4">
                    <div class="document-review-container">
                        <div class="document-message">
                            <label for="document-name" class="document-label">Document Name *</label>
                            <input type="text" id="document-name" class="document-input" required
                                name="document-name">
                            <span class="characters-remaining">Characters remaining: 72</span>
                        </div>
                        <div class="document-email-message">
                            <label for="email-message" class="document-label"> Message (Optional)</label>
                            <textarea id="email-message" class="document-textarea" name="message"></textarea>
                            <span class="characters-remaining">Characters remaining: 512</span>
                        </div>
                        <div class="document-controls">
                            <button type="button" class="document-prev-btn">Previous step</button>
                            <button type="submit" class="document-send-btn">Save</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.11.338/pdf.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.0.0/dist/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"
        integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"
        integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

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

            if (inputName === 'Signature') {
                var x = event.clientX;
                var y = event.clientY;

                var signatureDiv = document.createElement('div');
                signatureDiv.style.position = 'absolute';
                signatureDiv.style.left = x + 'px';
                signatureDiv.style.top = y + 'px';
                signatureDiv.style.backgroundImage = 'url("/signatures/' + selectedImage + '")';
                signatureDiv.style.backgroundSize = 'contain';
                signatureDiv.style.backgroundRepeat = 'no-repeat';
                signatureDiv.style.width = '100px';
                signatureDiv.style.height = '50px';

                makeDraggable(signatureDiv);

                var draggedElementsContainer = document.getElementById('dragged-elements-container');
                draggedElementsContainer.appendChild(signatureDiv);

                var signatureInput = document.querySelector('input[name="selected_images"]:checked');
                signatureInput.parentNode.removeChild(signatureInput);
            } else {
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

                makeDraggable(inputWrapper);

                var draggedElementsContainer = document.getElementById('dragged-elements-container');
                draggedElementsContainer.appendChild(inputWrapper);
            }
        }

        document.getElementById('save-signature-btns').addEventListener('click', function(event) {
            var selectedImage = document.querySelector('input[name="selected_images"]:checked').value;

            if (selectedImage) {
                var x = event.clientX;
                var y = event.clientY;

                var img = document.createElement('div');
                img.className = 'imagesDrag';
                img.style.position = 'absolute';
                img.style.left = x + 'px';
                img.style.top = y + 'px';
                img.style.backgroundImage = 'url("/signatures/' + selectedImage + '")';
                img.style.backgroundSize = 'contain';
                img.style.backgroundRepeat = 'no-repeat';
                img.style.width = '100px';
                img.style.height = '50px';

                var closeButton = document.createElement('div');
                closeButton.className = 'close-button';
                closeButton.innerHTML = '×';
                closeButton.style.position = 'absolute';
                closeButton.style.top = '0px';
                closeButton.style.right = '0px';
                closeButton.style.cursor = 'pointer';

                closeButton.addEventListener('click', function() {
                    img.parentNode.removeChild(img);
                });

                img.addEventListener('mouseover', function() {
                    closeButton.style.display = 'block';
                });

                img.addEventListener('mouseout', function() {
                    closeButton.style.display = 'none';
                });

                img.appendChild(closeButton);

                makeDraggable(img);

                var draggedElementsContainer = document.getElementById('dragged-elements-container');
                draggedElementsContainer.appendChild(img);

                document.getElementById('signature-popup').style.display = 'none';
            } else {
                alert('Please select an image to sign');
            }
        });


        document.getElementById('saved-signature-btns').addEventListener('click', function(event) {
            var selectedImage = document.querySelector('input[name="selected_imagess"]:checked').value;

            if (selectedImage) {
                var x = event.clientX;
                var y = event.clientY;

                var img = document.createElement('div');
                img.className = 'imagesDrag';
                img.style.position = 'absolute';
                img.style.left = x + 'px';
                img.style.top = y + 'px';
                img.style.backgroundImage = 'url("/storage/signatures/' + selectedImage + '")';
                img.style.backgroundSize = 'contain';
                img.style.backgroundRepeat = 'no-repeat';
                img.style.width = '100px';
                img.style.height = '50px';

                var closeButton = document.createElement('div');
                closeButton.className = 'close-button';
                closeButton.innerHTML = '×';
                closeButton.style.position = 'absolute';
                closeButton.style.top = '0px';
                closeButton.style.right = '0px';
                closeButton.style.cursor = 'pointer';

                closeButton.addEventListener('click', function() {
                    img.parentNode.removeChild(img);
                });

                img.addEventListener('mouseover', function() {
                    closeButton.style.display = 'block';
                });

                img.addEventListener('mouseout', function() {
                    closeButton.style.display = 'none';
                });

                img.appendChild(closeButton);

                makeDraggable(img);

                var draggedElementsContainer = document.getElementById('dragged-elements-container');
                draggedElementsContainer.appendChild(img);

                document.getElementById('signature-popup').style.display = 'none';
            } else {
                alert('Please select an image to sign');
            }
        });

        document.getElementById('save-signature-btn').addEventListener('click', function(event) {
            var selectedImage = document.querySelector('input[name="selected_image"]:checked').value;

            if (selectedImage) {
                var x = event.clientX;
                var y = event.clientY;

                var img = document.createElement('div');
                img.className = 'imagesDrag';
                img.style.position = 'absolute';
                img.style.left = x + 'px';
                img.style.top = y + 'px';
                img.style.backgroundImage = 'url("/signatures/' + selectedImage + '")';
                img.style.backgroundSize = 'contain';
                img.style.backgroundRepeat = 'no-repeat';
                img.style.width = '100px';
                img.style.height = '50px';

                var closeButton = document.createElement('div');
                closeButton.className = 'close-button';
                closeButton.innerHTML = '×';
                closeButton.style.position = 'absolute';
                closeButton.style.top = '0px';
                closeButton.style.right = '0px';
                closeButton.style.cursor = 'pointer';

                closeButton.addEventListener('click', function() {
                    img.parentNode.removeChild(img);
                });

                img.addEventListener('mouseover', function() {
                    closeButton.style.display = 'block';
                });

                img.addEventListener('mouseout', function() {
                    closeButton.style.display = 'none';
                });

                img.appendChild(closeButton);

                makeDraggable(img);

                var draggedElementsContainer = document.getElementById('dragged-elements-container');
                draggedElementsContainer.appendChild(img);

                document.getElementById('signature-popup').style.display = 'none';
            } else {
                alert('Please select an image to sign');
            }
        });



        function makeDraggable(element) {
            var isDragging = false;
            var offsetX, offsetY;
            var containerRect;

            var container = document.getElementById('chosen-file-image');
            containerRect = container.getBoundingClientRect();

            element.addEventListener('mousedown', function(e) {
                isDragging = true;
                offsetX = e.clientX - parseInt(element.style.left);
                offsetY = e.clientY - parseInt(element.style.top);
                document.addEventListener('mousemove', onMouseMove);
                document.addEventListener('mouseup', onMouseUp);
            });

            function onMouseMove(e) {
                if (isDragging) {
                    var newX = e.clientX - offsetX;
                    var newY = e.clientY - offsetY;

                    newX = Math.max(containerRect.left, Math.min(newX, containerRect.right - element.offsetWidth));
                    newY = Math.max(containerRect.top, Math.min(newY, containerRect.bottom - element.offsetHeight));

                    element.style.left = newX + 'px';
                    element.style.top = newY + 'px';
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
                const resepNames = document.querySelectorAll('input[name="resep_name[]"]');
                const resepEmails = document.querySelectorAll('input[name="resep_email[]"]');
                const documentName = document.querySelector('input[name="document-name"]').value;
                const chosenFileImage = document.getElementById('chosen-file-image').src;
                const message = document.getElementById('email-message').value;

                resepNames.forEach((input) => {
                    formData.append('resep_name[]', input.value);
                });

                resepEmails.forEach((input) => {
                    formData.append('resep_email[]', input.value);
                });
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

                const signatureImages = document.querySelectorAll(
                    '#dragged-elements-container .imagesDrag');
                const signatures = [];
                signatureImages.forEach(image => {
                    const backgroundImageUrl = image.style.backgroundImage.replace(/url\("(.*)"\)/,
                        '$1');
                    const top = image.style.top;
                    const left = image.style.left;
                    signatures.push({
                        url: backgroundImageUrl,
                        top,
                        left
                    });
                });
                formData.append('signatures', JSON.stringify(signatures));
                const loader = document.querySelector('.loader');
                loader.style.display = 'block';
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
                        loader.style.display = 'none';
                    })
                    .catch(error => {
                        swal("Success", "Your Document Has Been Signed!", 'success', {
                            button: true,
                            button: "OK",
                            timer: 3000,
                        });
                        window.location.href = "/document"
                        // swal("Error","Something went wrong",'error' ,{
                        //     button:true,
                        //     button:"OK",
                        //     timer:3000,
                        // });
                        loader.style.display = 'none';
                    });
            });
        });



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

            // document.getElementById('save').addEventListener('click', function() {

            document.getElementById('save').addEventListener('click', function(event) {
                signatureDataUrl = canvas.toDataURL();
                document.getElementById('signature-data-url').value = signatureDataUrl;
                event.preventDefault();
                // AJAX request to save the signature
                $.ajax({
                    url: '{{ route('getsig') }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        signature_data_url: signatureDataUrl
                    },
                    beforeSend: function(data) {
                        $('.loader').show();
                    },
                    success: function(response) {
                        if (response.success === 200) {
                            $('#back-button').hide();
                            $('#signature-pad').hide();
                            $('#clear').hide();
                            $('#save').hide();
                            $('#create-new-signature-button').show();
                            $('#save-signature-btn').show();
                            $('#signature-list').show();
                            console.log('Signature saved as Data URL:', signatureDataUrl);
                            swal({
                                icon: 'success',
                                title: 'Signature Created!',
                                text: 'Your signature has been created successfully.',
                                timer: 2000,
                                showConfirmButton: false
                            });

                            $.ajax({
                                type: 'GET',
                                url: '{{ route('SignCanvas') }}',
                                success: function(res) {
                                    $('.loader').hide();
                                    $('.signature-print').html(res.data);
                                }
                            });

                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error saving signature:', error);
                    }
                });
            });
        });
        // });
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

                var slopeInDegrees = parseInt(slope) + 'deg';

                signaturePreview.innerHTML = '<span style="color:' + textColor + '; font:' + fontSize + 'px ' +
                    fontValue + '; transform: rotate(' + slopeInDegrees + ');">' + userName + '</span>';
            }

            applyDesignBtn.addEventListener('click', updatePreview);

            userNameInput.addEventListener('input', function() {
                updatePreview();
            });

            clearDesignBtn.addEventListener('click', function() {
                signaturePreview.innerHTML = '';
            });

            var fontInputs = document.querySelectorAll('.signature-input:not(#user-name)');
            fontInputs.forEach(function(input) {
                input.addEventListener('input', updatePreview);
            });

            document.getElementById('signature-form').addEventListener('submit', function(event) {
                event.preventDefault();

                captureSignature((success) => {
                    if (success) {
                        submitForm();
                    }
                });
            });

            function captureSignature(callback) {
                html2canvas(signaturePreview, {}).then(function(canvas) {
                    var imageData = canvas.toDataURL();
                    document.getElementById('imageBase64').value = imageData;
                    callback(true);
                }).catch(function(error) {
                    console.error('Error capturing signature:', error);
                    callback(false);
                });
            }

            function submitForm() {
                var formData = new FormData(document.getElementById('signature-form'));

                $.ajax({
                    type: 'POST', // Ensure the method is POST
                    url: '/savetyped-signature', // Ensure this matches your route
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                            'content')
                    },
                    beforeSend: function(data) {
                        $('.loader').show();
                    },
                    success: function(data) {
                        if (data.success) {
                            swal({
                                icon: 'success',
                                title: 'Signature Created!',
                                text: 'Your signature has been created successfully.',
                                timer: 2000,
                                showConfirmButton: false
                            });
                            $('#back-btn').hide();
                            $('#signature-form').hide();
                            $('#apply-design').hide();
                            $('#clear-design').hide();
                            $('#create-new-signature-btn').show();
                            $('#save-signature-btns').show();
                            $('input#user-name').val('');
                            $('#signature-preview').empty();
                            $.ajax({
                                type: 'GET',
                                url: '{{ route('SignInput') }}',
                                success: function(res) {
                                    $('.loader').hide();
                                    $('.helloWorld').html(res.data);
                                }
                            });
                        } else {
                            swal({
                                icon: 'error',
                                title: 'Something Went Wrong!',
                                text: 'An error occurred while creating your signature. Please try again.',
                                timer: 2000,
                                showConfirmButton: false
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                    }
                });
            }


        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Function to show the signature popup
            function showSignaturePopup() {
                document.getElementById('signature-popup').style.display = 'block';
            }

            // Add dragstart event listener to the draggable signature input
            document.querySelectorAll('.draggable-input').forEach(function(element) {
                element.addEventListener('dragend', function(event) {
                    if (element.getAttribute('data-inputname') === 'Signature') {
                        showSignaturePopup();
                    }
                });
            });
        });
    </script>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const signatureImage = document.getElementById('signature-image');
            const signaturePad = document.getElementById('signature-pad');
            const createNewSignatureLink = document.getElementById('create-new-signature-link');
            const saveSignatureBtn = document.getElementById('save-signature-btn');

            if (createNewSignatureLink) {
                createNewSignatureLink.addEventListener('click', function(event) {
                    event.preventDefault();
                    signatureImage.classList.add('hidden');
                    createNewSignatureLink.classList.add('hidden');
                    signaturePad.classList.remove('hidden');
                    saveSignatureBtn.classList.remove('hidden');
                });
            }
        })
    </script>
    <script>
        $(document).ready(function() {
            $('.fas.fa-ellipsis-v').on('click', function() {
                $(this).next('.dropdown-menu').toggleClass('show');
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('.delete-btn').on('click', function(e) {
                e.preventDefault();
                var image = $(this).data('image');
                var confirmDelete = confirm("Are you sure you want to delete this image?");
                if (confirmDelete) {
                    $.ajax({
                        type: 'POST',
                        url: '{{ route('delete-image') }}',
                        data: {
                            '_token': '{{ csrf_token() }}',
                            'image': image
                        },
                        beforeSend: function(response) {
                            $('.loader').show();
                        },
                        success: function(data) {
                            $('.loader').hide();

                            if (data.success) {
                                $(`img[src*="${image}"]`).parent().remove();
                                swal("Success", "Signature Deleted Successfully!", 'success', {
                                    button: true,
                                    button: "OK",
                                    timer: 3000,
                                });
                            } else {
                                swal("Error", "Error deleting image!", 'error', {
                                    button: true,
                                    button: "OK",
                                    timer: 3000,
                                });
                            }
                        }
                    });
                }
            });
        });

        const signatureList = document.getElementById('signature-list');
        const canvas = document.getElementById('signature-pad');
        const createNewSignatureButton = document.getElementById('create-new-signature-button');
        const backButton = document.getElementById('back-button');
        const form = document.getElementById('document-form-step-4');
        const signNowButton = document.getElementById('save-signature-btn');
        const clearButton = document.getElementById('clear');
        const saveButton = document.getElementById('save');

        createNewSignatureButton.addEventListener('click', () => {
            signatureList.style.display = 'none';
            canvas.style.display = 'block';
            createNewSignatureButton.style.display = 'none';
            backButton.style.display = 'block';
            form.style.display = 'block';
            signNowButton.style.display = 'none';
            clearButton.style.display = 'block';
            saveButton.style.display = 'block';
        });

        backButton.addEventListener('click', () => {
            signatureList.style.display = 'flex';
            canvas.style.display = 'none';
            createNewSignatureButton.style.display = 'block';
            backButton.style.display = 'none';
            form.style.display = 'none';
            signNowButton.style.display = 'block';
            clearButton.style.display = 'none';
            saveButton.style.display = 'none';
        });

        function closePopup() {
            document.getElementById("signature-popup").style.display = "none";
        }
        $(document).ready(function() {
            $('.delete-button').on('click', function(e) {
                e.preventDefault();
                var imageId = $(this).data('image-id');
                var confirmDelete = confirm('Are you sure you want to delete this image?');
                if (confirmDelete) {
                    $.ajax({
                        type: 'POST',
                        url: '{{ route('image-delete') }}',
                        data: {
                            '_token': '{{ csrf_token() }}',
                            'image_id': imageId
                        },
                        beforeSend: function(response) {
                            $('.loader').show();
                        },
                        success: function(data) {
                            $('.loader').hide();

                            if (data.success) {
                                $('#imagess').remove();
                                swal("Success", "Signature Deleted Successfully!", 'success', {
                                    button: true,
                                    button: "OK",
                                    timer: 3000,
                                });
                            } else {
                                swal("Error", "Error deleting image!", 'error', {
                                    button: true,
                                    button: "OK",
                                    timer: 3000,
                                });
                            }
                        }
                    });
                }
            });
        });

        const createNewSignatureBtn = document.getElementById('create-new-signature-btn');

        const signatureForm = document.getElementById('signature-form');

        const backBtn = document.getElementById('back-btn');
        const signNowBtn = document.getElementById('save-signature-btns');
        const signatureImageContainer = document.getElementById('signature-image-container');

        createNewSignatureBtn.addEventListener('click', () => {
            if (signatureImageContainer) signatureImageContainer.style.display = 'none';
            if (createNewSignatureBtn) createNewSignatureBtn.style.display = 'none';
            if (signNowBtn) signNowBtn.style.display = 'none';
            if (signatureForm) signatureForm.style.display = 'block';
            if (backBtn) backBtn.style.display = 'block';
        });

        backBtn.addEventListener('click', () => {
            signatureForm.style.display = 'none';
            backBtn.style.display = 'none';

            signatureImageContainer.style.display = 'block';
            createNewSignatureBtn.style.display = 'block';
            signNowBtn.style.display = 'block';
        });
    </script>
    <script>
        const addBtn = document.querySelector('.document-add-btn');
        const recipientsBox = document.querySelector('.document-recipients-box');
        const addBtnContainer = document.querySelector('.document-recipients-add-box');

        addBtn.addEventListener('click', () => {
            const newFields = `
                        <div class="recpients-fields">
                            <div class="recp-field">
                                <input type="text" class="document-recipients-input" placeholder="Recipient Name"
                                    list="document-recipients-suggestions" name="resep_name[]">
                            </div>
                            <div class="recp-field">
                                <input type="email" class="document-recipients-email" placeholder="Recipient Email"
                                    required name="resep_email[]">
                            </div>
                            <div class="recp-field">
                                <select class="document-recipients-action">
                                    <option value="needs-to-sign">Needs to Sign</option>
                                </select>
                            </div>
                            <div class="recp-field recp-close-btn">
                                <button type="button" class="remove-btn">x</button>
                            </div>
                        </div>
                    `;
            addBtnContainer.insertAdjacentHTML('beforebegin', newFields);

            const removeBtns = document.querySelectorAll('.remove-btn');
            removeBtns.forEach((btn) => {
                btn.addEventListener('click', (e) => {
                    e.target.parentNode.parentNode.remove();
                });
            });
        });

        $(document).ready(function() {
            $('#create-new-signature-btn').click(function() {
                $('#clear-design').show();
                $('#apply-design').show();
            });
        });
    </script>
    <script>
        $(document).ready(function() {
                    $(document).ready(function() {
                        $('#upload_sig').change(function() {
                            var file = this.files[0];
                            var formData = new FormData();
                            formData.append('upload_sig', file);

                            if (file.type !== 'image/png' && file.type !== 'image/jpeg' && file.type !==
                                'image/jpg') {
                                swal("Error", "Only PNG, JPG, and JPEG images are allowed", 'error', {
                                    button: true,
                                    button: "OK",
                                    timer: 3000,
                                });
                                return;
                            }

                            if (file.size > 500000) {
                                swal("Error", "Maximum file size is 500KB", 'error', {
                                    button: true,
                                    button: "OK",
                                    timer: 3000,
                                });
                                return;
                            }

                            $.ajaxSetup({
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                }
                            });

                            $.ajax({
                                type: 'POST',
                                url: '{{ route('upload.signature') }}',
                                data: formData,
                                processData: false,
                                contentType: false,
                                beforeSend: function(response){
                                    $('.loader').show();
                                },
                                success: function(response) {
                                    $('#upload_sig').val('');
                                 
                                    swal("Success", "Signature uploaded successfully", 'success', {
                                        button: true,
                                        button: "OK",
                                        timer: 3000,
                                    });
                                    $.ajax({
                                        type: 'GET',
                                        url: '{{ route('uploadSign') }}',
                                        success: function(res) {
                                            $('.loader').hide();
                                            $('.UploadSignature').html(res.data);
                                        }
                                    });                                    
                                },
                                error: function(xhr, status, error) {
                                    console.log(xhr.responseText);
                                }
                            });
                        });
                    });
                });
    </script>
</body>

</html>
