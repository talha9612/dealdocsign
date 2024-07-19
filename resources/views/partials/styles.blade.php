<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
<style>
    .text-danger{
        color: #EA5455;
    }
    .modal {
        display: none;
        position: fixed;
        z-index: 1;
        padding-top: 60px;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgb(0, 0, 0);
        background-color: rgba(0, 0, 0, 0.4);
    }

    .modal-content {
        background-color: #fefefe;
        margin: 5% auto;
        padding: 20px;
        border: 1px solid #888;
        width: 80%;
    }

    .close {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
    }

    .close:hover,
    .close:focus {
        color: black;
        text-decoration: none;
        cursor: pointer;
    }

    #signature-pad {
        border: 1px solid #ced4da;
        border-radius: 4px;
        height: 300px;
        cursor: crosshair;
    }
    .chosen-file-iframe {
            width: 900px;
            height: 100vh;
            border: none;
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
        }

        .optional-step {
            display: none;
        }

        #draggableMenu {
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 4px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .draggable-input {
            border: none;
            border-bottom: 1px solid #ced4da;
            padding: 10px;
            margin-bottom: 10px;
            width: calc(100% - 20px);
        }

        .draggable-input:focus {
            outline: none;
            border-bottom-color: #495057;
        }
        .loader{
            position: fixed;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            z-index: 9999;
            background: url('{{ asset('assets/img/spinner2.gif') }}') 50% 50% no-repeat rgb(63 62 51 / 27%);
            background-size: 120px
        }
        .close-button {
            display: none;
            font-size: 18px;
            font-weight: bold;
            color: black;
            padding: 2px 5px;
            border-radius: 50%;
            cursor: pointer;
        }

        .close-button:hover {
            color: red;
        }

        .imagesDrag {
            cursor: all-scroll;
        }

        #signature-pad {
            display: none;
        }

        #back-button {
            display: none;
        }

        .btn {
            background-color: #04AA6D;
            border: none;
            color: white;
            padding: 7px 10px;
            border-radius: 3px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            margin: 4px 2px;
            cursor: pointer;
        }

        .btn-primary {
            background-color: #007BFF;
        }

        #signature-popup {
            overflow-y: auto;
            max-height: auto;
        }

        .dropdown-menu {
            position: absolute;
            top: 25px;
            right: 0;
            background-color: #f9f9f9;
            border: 1px solid #ccc;
            border-radius: 4px;
            padding: 5px 0;
            display: none;
        }

        .dropdown-menu.show {
            display: block;
        }

        .dropdown-item {
            padding: 10px 20px;
            font-size: 14px;
            color: #333;
            text-decoration: none;
            display: block;
        }

        .dropdown-item:hover {
            background-color: #f0f0f0;
            color: #337ab7;
        }

        .dropdown-item:active {
            background-color: #337ab7;
            color: #fff;
        }

        .popup-content {
            margin-top: 5%;
            margin-left: 30%;
        }

        .field-value {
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

        #signature-preview {
            padding-top: 5px;
            margin: 5px;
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
        }
        .container {
                max-width: 800px;
                margin: 40px auto;
                padding: 20px;
                background-color: #f9f9f9;
                border: 1px solid #ddd;
                border-radius: 10px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            }

            /* Add some basic styling to our card */
            .card {
                width: 90%;
                background-color: #fff;
                border: 1px solid #ddd;
                height: 120px;
                border-radius: 10px;
                padding: 20px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                margin: 20px;
            }

            .card .card-header {
                padding: 10px;
            }

            .card .card-body {
                padding: 20px;
            }

            /* Button styles */
            .btn {
                /* Reset button styles */
                border: none;
                padding: 10px 20px;
                text-decoration: none;
                font-size: 16px;
                cursor: pointer;
                border-radius: 5px;
            }

            /* Primary button styles */
            .btn-primary {
                background-color: #337ab7;
                /* Blue color */
                color: #ffffff;
                /* White text color */
            }

            .btn-primary:hover {
                background-color: #23527c;
                /* Darker blue color on hover */
            }

            .form-control {
                /* General styles */
                display: block;
                width: 80%;
                padding: 0.5rem 0.75rem;
                font-size: 1rem;
                font-family: inherit;
                line-height: 1.5;
                color: #495057;
                background-color: #fff;
                background-clip: padding-box;
                border: 1px solid #ced4da;
                border-radius: 0.25rem;
                transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;

                /* Focus state */
                &:focus {
                    border-color: #80bdff;
                    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
                }

                /* Disabled state */
                &:disabled {
                    background-color: #e9ecef;
                    opacity: 0.65;
                }

                /* Error state */
                &.is-invalid {
                    border-color: #dc3545;
                    padding-right: calc(1.5em + 0.75rem);
                    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4'/%3e%3c/svg%3e");
                    background-repeat: no-repeat;
                    background-position: right calc(0.375em + 0.1875rem) center;
                    background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
                }
            }

            .text-danger {
                color: #dc3545;
                /* red color */
                font-weight: bold;
            }

            .text-danger:hover {
                color: #c82333;
                /* darker red color on hover */
            }
            
</style>