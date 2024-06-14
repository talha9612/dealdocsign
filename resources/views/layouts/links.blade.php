<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://kit.fontawesome.com/64d58efce2.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
    <title>Sign in & Sign up Form</title>
    @include('layouts.styleS')
    <style>
        .chosen-file-iframe {
            width: 900px;
            height: 100vh;
            /* Optionally, set the height to take up the full viewport height */
            border: none;
            /* Optionally, remove iframe border */
        }

        .draggable-menu {
            position: fixed;
            top: 0;
            right: 0;
            width: 200px;
            height: 100vh;
            background-color: #f8f9fa;
            border-left: 1px solid #ccc;
            z-index: 9999;
            padding: 20px;
        }

        .field {
            margin-bottom: 20px;
            display: flex;
            flex-direction: column;
        }

        .field-label {
            font-weight: bold;
            margin-bottom: 5px;
        }

        .field-value {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }

        .field-value[type="date"] {
            padding: 8px;
        }

        .active-step {
            border-bottom: 2px solid blue;
            /* Underline */
        }

        .optional-step {
            display: none;
            /* Hide all steps by default */
        }

        #draggableMenu {
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 4px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        /* Remove all borders except the bottom border for inputs */
        .draggable-input {
            border: none;
            border-bottom: 1px solid #ced4da;
            padding: 10px;
            margin-bottom: 10px;
            width: calc(100% - 20px);
            /* Adjust width if needed */
        }

        /* Optional: add some focus styles for better user experience */
        .draggable-input:focus {
            outline: none;
            border-bottom-color: #495057;
        }
    </style>
</head>

<body>
