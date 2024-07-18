<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DealDocSign Documents</title>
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

            @if($document->draggable_inputs)
            @foreach(json_decode($document->draggable_inputs, true) as $inputData)
            @if(isset($inputData['type']) && isset($inputData['placeholder']) && isset($inputData['value']) && isset($inputData['top']) && isset($inputData['left']))
                <input type="{{ $inputData['type']  }}" placeholder="{{ $inputData['placeholder'] }}" value="{{ $inputData['value'] }}" style="position: absolute; top: {{ $inputData['top'] }}; left: {{ $inputData['left'] }};">
            @else
            @foreach(array_map(function($input) {
                return json_decode($input, true);
            }, json_decode($document->draggable_inputs)) as $inputData)
                @if(!empty($inputData['value']))
                    <input type="{{ $inputData['type']  }}" placeholder="{{ $inputData['placeholder'] }}" value="{{ $inputData['value'] }}" style="position: absolute; top: {{ $inputData['top'] }}; left: {{ $inputData['left'] }};">
                @endif
                @endforeach
                @endif
            @endforeach
            @endif
        
        </div>
    </div>

</body>

</html>
