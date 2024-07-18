
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DealDocSign Documents</title>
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
        .img{
            width: 100px;
            height: 50px;
        }
    </style>
</head>

<body>

    <div style="margin-bottom: 240px;"></div>
    <div class="container">
        <div >
            <img src="{{ asset('storage/files/'.$document->chosen_file_image) }}" alt="">



            @if (str_starts_with($document->draggable_inputs, '[{"type"'))
            @foreach (json_decode($document->draggable_inputs) as $inputJson)
                @php
                    $input = json_decode($inputJson, true);
                @endphp
                @if (isset($input['value']) && !empty($input['value']))
                    <input type="{{ $input['type'] }}" placeholder="{{ $input['placeholder'] }}"
                        value="{{ $input['value'] }}"
                        style="position: absolute; top: {{ $input['top'] }}; left: {{ $input['left'] }};"
                        class="draggable-input">
                @endif
            @endforeach
        @else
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



@if($document->signatures !== null)
    @php
        $signaturesJson = $document->signatures;
        $signatures = json_decode($signaturesJson, true);
        $data = json_decode($signatures);

        foreach ($data as $signature) {
            echo "<img class='img' src='" .
                asset($signature->url) .
                "' style='position: absolute; top: " .
                $signature->top .
                '; left: ' .
                $signature->left .
                "' alt='Signature Image'>";
        }
    @endphp
@else
    {{-- <p>No signature image available</p> --}}
@endif
            {{-- @foreach(json_decode($document->draggable_inputs, true) as $inputData)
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
            @php
            $signaturesJson = $document->signatures;
            $signatures = json_decode($signaturesJson, true);
            $data = json_decode($signatures);

            foreach ($data as $signature) {
                echo "<img class='img' src='".asset($signature->url)."' style='position: absolute; top: ".$signature->top."; left: ".$signature->left."' alt='Signature Image'>";
            }
        @endphp --}}


        </div>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.11.338/pdf.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.0.0/dist/html2canvas.min.js"></script>

    <script src="{{ asset('assets/js/app.js') }}"></script>
    <script>
        $('input').prop('disabled', true);
        $('input').on('keypress', function(event) {
  event.preventDefault();
  return false;
});
    </script>
</body>

</html>

