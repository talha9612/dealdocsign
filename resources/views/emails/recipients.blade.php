<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CocoSign Documents</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/document.css') }}">
    <style>
       .container {
            max-width: 1094px;
            margin: 40px auto;
            padding: 20px;
            background-color: #fff;
            border: 1px solid #ddd;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>
    <div id="signature-popup" class="signature-popup" style="display:none;">
        <span class="close-btn btn-success"></span>
        <div class="popup-content scrollable-content">

            <div class="signature-tabs">
                <button class="tab-btn active" onclick="openTab(event, 'tab-typed')"><i class="fas fa-keyboard"></i>
                    Typed</button>
                <button class="tab-btn" onclick="openTab(event, 'tab-drawn')"><i class="fas fa-pencil-alt"></i>
                    Drawn</button>
                <button class="tab-btn" onclick="openTab(event, 'tab-uploaded')"><i class="fas fa-upload"></i>
                    Uploaded</button>
                <span style="margin-left: 200px; margin-top: 20px; cursor: pointer;"
                    onclick="closePopup()">&times;</span>
            </div>
            <div id="tab-typed" class="tab-content" style="display: block;">
                <p>Create Signature</p>
                <div class="helloWorld" id="signature-listing" style="display: flex; flex-wrap: wrap;">
                    @include('ajax.singature-input')
                </div>
                <button id="create-new-signature-btn">Create new Signature</button>
                <button id="back-btn" style="display: none;">Back</button>
                <button id="save-signature-btns" style="float: right;" class="btn btn-primary">Sign
                    Now</button>
                <form id="signature-form" style="display: none;" method="POST" action="/saveyped-signature"
                    style="display: block;">
                    @csrf <!-- CSRF token for Laravel -->
                    <div class="signature-container">
                        <div class="left-section">
                            <div>
                                <label for="user-name">Name:</label>
                                <input type="text" id="user-name" name="user_name" class="signature-input">
                            </div>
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
                    <button type="submit" id="apply-design">Submit</button>
                    <button type="button" id="clear-design">Clear</button>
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
                        <div style="display: flex; flex-wrap: wrap;" id="signature-list">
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
                <p>Upload Signature</p>
            </div>
        </div>
    </div>
    <div style="margin-bottom: 240px;"></div>
    <div class="container">
        <div >
            <img src="{{ asset('storage/files/'.$document->chosen_file_image) }}" alt="">
            @foreach(array_map(function($input) {
                return json_decode($input, true);
            }, json_decode($document->draggable_inputs)) as $inputData)
                <input class="saveData" type="{{ $inputData['type']  }}" placeholder="{{ $inputData['placeholder'] }}" value="{{ $inputData['value'] }}" style="position: absolute; top: {{ $inputData['top'] }}; left: {{ $inputData['left'] }};">
            @endforeach


            @php
function recursiveJsonDecode($data) {
    if (is_string($data)) {
        $data = json_decode($data, true);
        if (json_last_error()!== JSON_ERROR_NONE) {
            // Handle the error, e.g. log it or throw an exception
            Log::error("Error decoding JSON: ". json_last_error_msg());
            return [];
        }
    }
    if (is_array($data)) {
        foreach ($data as &$value) {
            if (is_string($value)) {
                $value = recursiveJsonDecode($value);
            }
        }
    }
    return $data;
}

$signatureInputData = recursiveJsonDecode($document->signature);

if (!isset($signatureInputData['type']) ||!isset($signatureInputData['placeholder']) ||!isset($signatureInputData['value']) ||!isset($signatureInputData['top']) ||!isset($signatureInputData['left'])) {
    // Handle the error, e.g. log it or throw an exception
    Log::error("Invalid signature input data structure");
} else {
    echo '<input type="'. $signatureInputData['type'] . '" placeholder="'. $signatureInputData['placeholder']. '" value="'. $signatureInputData['value']. '" style="position: absolute; top: '. $signatureInputData['top']. '; left: '. $signatureInputData['left']. ';">';
}
@endphp

        </div>
        <button id="save-btn">Save</button>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.11.338/pdf.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.0.0/dist/html2canvas.min.js"></script>

    <script>
        $(document).ready(function() {
    $('input[type="text"][placeholder="Signature"]').on('click', function() {
        $('#signature-popup').show();
    });
});
$(document).ready(function() {
    $('#save-btn').on('click', function() {
        var inputs = [];
        $('.saveData').each(function() {
            var inputObj = {
                type: $(this).attr('type'),
                placeholder: $(this).attr('placeholder'),
                value: $(this).val(),
                top: $(this).css('top'),
                left: $(this).css('left')
            };
            inputs.push(inputObj);
        });

        $.ajax({
            type: 'POST',
            url: '{{ route('update-document', $document->id) }}',
            data: {
                _token: '{{ csrf_token() }}',
                draggable_inputs: JSON.stringify(inputs),
                status: 'completed'
            },
            success: function(data) {
                console.log('Document updated successfully!');
            },
            error: function(xhr, status, error) {
                console.log('Error updating document:', error);
            }
        });
    });
});
        </script>

</body>
</html>
