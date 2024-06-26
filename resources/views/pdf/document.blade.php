<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CocoSign Documents</title>

</head>

<body>
    <img src="{{ asset('storage/files/'.$document->chosen_file_image) }}" alt="">
            @foreach(array_map(function($input) {
                return json_decode($input, true);
            }, json_decode($document->draggable_inputs)) as $inputData)
                    <input type="{{ $inputData['type']  }}" placeholder="{{ $inputData['placeholder'] }}" value="{{ $inputData['value'] }}" style="position: absolute; top: {{ $inputData['top'] }}; left: {{ $inputData['left'] }};">

            @endforeach
    <script>
        jQuery('input').prop('disabled', true);
        jQuery('input').on('keypress', function(event) {
  event.preventDefault();
  return false;
});
    </script>
</body>

</html>
