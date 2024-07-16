@php($selectedImages = null)
@php($counters = 0)
@forelse ($createSignatures as $createSign)
    @if (!empty($createSign->create_sig))
        @if ($counters % 2 == 0 && $counters != 0)
</div>
<div style="display: flex;">
@endif
<div id="imagess">
    <div class="" id="signature-image-container"
        style="border: 1px solid #CED4DA; border-radius: 4px; padding: 10px; margin: 10px; margin-left: -5px; position: relative;">
        <img src="{{ asset('signatures/' . $createSign->create_sig) }}" alt="Signature Preview"
            class="img-fluid m-5">
        <input type="radio" name="selected_images" value="{{ $createSign->create_sig }}"
            @if ($counters == 0) checked @endif
            style="float: left; margin-top: 10px; margin-right: 10px;">
        <div style="position: absolute; top: 10px; right: 10px; cursor: pointer;">
            <i class="fas fa-ellipsis-v" data-toggle="dropdown"></i>
            <div class="dropdown-menu">
                <a class="dropdown-item" href="#">Edit</a>
                <a class="dropdown-item delete-button" href="#"
                    data-image-id="{{ $createSign->create_sig }}">Delete</a>
            </div>
        </div>
    </div>
</div>
@php($counters++)
@endif
@empty
<p>No signatures found</p>
@endforelse