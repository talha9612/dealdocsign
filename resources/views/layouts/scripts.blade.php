  <script src="{{ asset('assets/js/app.js') }}"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.11.338/pdf.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.min.js"></script>

  <script>
      document.addEventListener("DOMContentLoaded", function() {
          const nextButtons = document.querySelectorAll(".document-next-btn");
          const prevButtons = document.querySelectorAll(".document-prev-btn");

          function moveToNextStep(currentStep, nextStep) {
              currentStep.classList.remove("active");
              nextStep.classList.add("active");
          }

          function toggleNextButtonVisibility() {
              const currentStep = this.closest(".document-step");
              const nextButton = currentStep.querySelector(".document-next-btn");

              // Check if all required inputs in the current step are filled
              const allInputsFilled = Array.from(currentStep.querySelectorAll(
                  "input[required], select[required]")).every(input => input.value.trim() !== '');

              // Display the next button if all inputs are filled, otherwise hide it
              nextButton.style.display = allInputsFilled ? "block" : "none";
          }

          // Hide all next buttons initially
          nextButtons.forEach(function(button) {
              button.style.display = "none";
          });

          // Add event listeners for next buttons
          nextButtons.forEach(function(button) {
              button.addEventListener("click", function() {
                  const currentStep = button.closest(".document-step");
                  const nextStep = currentStep.nextElementSibling;
                  moveToNextStep(currentStep, nextStep);
              });
          });

          // Add event listeners for previous buttons
          prevButtons.forEach(function(button) {
              button.addEventListener("click", function() {
                  const currentStep = button.closest(".document-step");
                  const prevStep = currentStep.previousElementSibling;
                  moveToNextStep(currentStep, prevStep);
              });
          });

          // Add event listeners for input fields to toggle next button visibility
          const inputFields = document.querySelectorAll(".document-section input, .document-section select");
          inputFields.forEach(function(input) {
              input.addEventListener("input", toggleNextButtonVisibility);
          });
      });
  </script>

  <script>
      function handleFileSelect(event) {
          const file = event.target.files[0];
          const reader = new FileReader();

          reader.onload = function(e) {
              const fileData = e.target.result;
              const fileType = getFileType(file.name);

              if (fileType === 'pdf') {
                  // Display PDF
                  displayPDF(fileData);
              } else if (fileType === 'docx' || fileType === 'doc') {
                  alert(
                      'Word documents are not supported for direct display. You may need to convert them to PDF or use a document viewer.'
                  );
              } else {
                  // Display image
                  displayImage(fileData);
              }
          };

          reader.readAsDataURL(file);
      }

      function getFileType(fileName) {
          const extension = fileName.split('.').pop().toLowerCase();
          return extension;
      }

      function displayPDF(pdfData) {
          const loadingTask = pdfjsLib.getDocument({
              data: atob(pdfData.split(',')[1])
          });

          loadingTask.promise.then(function(pdf) {
              // Fetch the first page
              pdf.getPage(1).then(function(page) {
                  const canvas = document.createElement('canvas');
                  const context = canvas.getContext('2d');
                  const viewport = page.getViewport({
                      scale: 1
                  });

                  // Set canvas dimensions
                  canvas.height = viewport.height;
                  canvas.width = viewport.width;

                  // Render PDF page into canvas context
                  const renderContext = {
                      canvasContext: context,
                      viewport: viewport
                  };
                  page.render(renderContext).promise.then(function() {
                      // Display the rendered page on the chosen file image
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
  </script>

  <script>
      function allowDrop(event) {
          event.preventDefault();
      }

      function drop(event) {
          event.preventDefault();
          var data = event.dataTransfer.getData("text");
          var inputName = event.dataTransfer.getData("inputName");
          var inputType = event.dataTransfer.getData("inputType");

          var draggedElement = document.getElementById(data);

          if (draggedElement && draggedElement.tagName === 'DIV' && draggedElement.className.includes('field')) {
              var clone = draggedElement.cloneNode(true);
              clone.id = generateUniqueId(); // Assign a unique ID to the cloned element

              // Remove any existing close button event listeners
              var closeButton = clone.querySelector('.close-button');
              closeButton.removeEventListener('click', handleCloseButtonClick);

              // Add event listener to the cloned close button
              closeButton.addEventListener('click', handleCloseButtonClick);

              var draggedElementsContainer = document.getElementById('dragged-elements-container');
              draggedElementsContainer.appendChild(clone);
          } else {
              var newInput = document.createElement('INPUT');
              newInput.type = inputType;
              newInput.className = 'field-value';

              var inputLabel = document.createElement('LABEL');
              inputLabel.textContent = inputName;

              var inputWrapper = document.createElement('DIV');
              inputWrapper.className = 'input-wrapper';

              var closeButton = document.createElement('SPAN');
              closeButton.className = 'close-button';
              closeButton.textContent = '×';

              // Add event listener to the new close button
              closeButton.addEventListener('click', handleCloseButtonClick);

              inputWrapper.appendChild(closeButton);
              inputWrapper.appendChild(inputLabel);
              inputWrapper.appendChild(newInput);

              inputWrapper.style.position = 'absolute';
              inputWrapper.style.top = event.clientY + 'px';
              inputWrapper.style.left = event.clientX + 'px';

              console.log(`Dragged input type: ${inputType}, name: ${inputName}`);

              var draggedElementsContainer = document.getElementById('dragged-elements-container');
              draggedElementsContainer.appendChild(inputWrapper);
          }
      }

      function handleCloseButtonClick(event) {
          var inputWrapper = event.target.closest('.input-wrapper');
          if (inputWrapper) {
              inputWrapper.parentNode.removeChild(inputWrapper);
          }
      }

      function generateUniqueId() {
          return 'id-' + Math.random().toString(36).substr(2, 16);
      }
  </script>

  <script>
      document.addEventListener('DOMContentLoaded', function() {
          document.querySelector('.complete-btn').addEventListener('click', function() {
              // Gather data from all forms
              const formData = new FormData();

              // Step 1: Add Documents
              const fileInput = document.getElementById('document-choose-file');
              if (fileInput.files.length > 0) {
                  formData.append('file', fileInput.files[0]);
              }

              // Step 2: Add Recipients
              const recipientName = document.querySelector('.document-recipients-input').value;
              const recipientEmail = document.querySelector('.document-recipients-email').value;
              const recipientAction = document.querySelector('.document-recipients-action').value;
              formData.append('recipient_name', recipientName);
              formData.append('recipient_email', recipientEmail);
              formData.append('recipient_action', recipientAction);

              // Step 3: Add Fields
              const fields = document.querySelectorAll('.field-value');
              fields.forEach((field, index) => {
                  formData.append(`field_${index}_name`, field.name);
                  formData.append(`field_${index}_value`, field.value);
              });

              // Send AJAX request
              fetch('/testing', {
                      method: 'POST',
                      body: formData,
                      headers: {
                          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                              .getAttribute(
                                  'content')
                      }
                  })
                  .then(response => response.json())
                  .then(data => {
                      console.log(data);
                      // Handle response from the controller
                  })
                  .catch(error => {
                      console.error('Error:', error);
                  });
          });
      });
  </script>
