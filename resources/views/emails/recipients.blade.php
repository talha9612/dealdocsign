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

    <div style="margin-bottom: 240px;"></div>
    <div class="container">
        <div >
            <img src="{{ asset('storage/files/'.$document->chosen_file_image) }}" alt="">
            @foreach(array_map(function($input) {
                return json_decode($input, true);
            }, json_decode($document->draggable_inputs)) as $inputData)
                <input type="{{ $inputData['type']  }}" placeholder="{{ $inputData['placeholder'] }}" value="{{ $inputData['value'] }}" style="position: absolute; top: {{ $inputData['top'] }}; left: {{ $inputData['left'] }};">
            @endforeach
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
    $('#save-btn').on('click', function() {
        var inputs = [];
        $('input').each(function() {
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