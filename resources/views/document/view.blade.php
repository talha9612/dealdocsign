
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
            max-width: 1140px;
    margin: 40px auto;
    padding: 20px;
    overflow: hidden;
    display: block;
    position: relative;
        }
        .img{
            width: 100px;
            height: 50px;
        }
        .view-doc{
            float: left;
    margin: 0 20px;
    background: #fff;
    padding: 10px;
    display: block;
    user-select: none;
    width: 1000px;
    height: 1294px;
    flex: 1 1 0%;
    outline: rgb(204, 204, 204) solid 1px;
    box-shadow: rgba(160, 160, 160, 0.4) 0px 0px 5px 0px;
    align-items: center;
    display: flex;
    justify-content: center;
    position: relative;
        }
        .view-doc .doc-image{
            width: 100%
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="view-doc">
            <img class="doc-image" src="{{ asset('storage/files/'.$document->chosen_file_image) }}" alt="">



            @if (str_starts_with($document->draggable_inputs, '[{"type"'))
            @foreach (json_decode($document->draggable_inputs) as $inputJson)
                @php
                    $input = json_decode($inputJson, true);
                @endphp
                @if (isset($input['value']) && !empty($input['value']))
                    <input type="{{ $input['type'] }}" placeholder="{{ $input['placeholder'] }}"
                        value="{{ $input['value'] }}"
                        style="background: transparent; border: none; position: absolute; top: {{ $input['top'] }}; left: {{ $input['left'] }};"
                        class="draggable-input">
                @endif
            @endforeach
        @else
        @if($document->draggable_inputs !== null)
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
    @else

    @endif
        @endif



        @if(isset($document->signatures))
        @php
            $signaturesJson = $document->signatures;
            $signatures = json_decode($signaturesJson, true);
            
            // Check if the decoded value is an array
            if (is_array($signatures)) {
                foreach ($signatures as $signature) {
                    if (is_array($signature)) {
                        echo "<img class='img' src='" .
                            asset($signature['url']) .
                            "' style='position: absolute; top: " .
                            $signature['top'] .
                            '; left: ' .
                            $signature['left'] .
                            "' alt='Signature Image'>";
                    } else {
                        $data = json_decode($signature, true);
                        foreach ($data as $sig) {
                            echo "<img class='img' src='" .
                                asset($sig['url']) .
                                "' style='position: absolute; top: " .
                                $sig['top'] .
                                '; left: ' .
                                $sig['left'] .
                                "' alt='Signature Image'>";
                        }
                    }
                }
            } else {
                $data = json_decode($signatures, true);
                foreach ($data as $signature) {
                    echo "<img class='img' src='" .
                        asset($signature['url']) .
                        "' style='position: absolute; top: " .
                        $signature['top'] .
                        '; left: ' .
                        $signature['left'] .
                        "' alt='Signature Image'>";
                }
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
