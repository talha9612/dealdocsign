@forelse($uploadSignatures as $uploadSignature)
    <div style="display: flex;">
        <div
        style="border: 1px solid #CED4DA; border-radius: 4px; padding: 10px; margin: 10px; margin-left: -5px; position: relative;">
        <input type="radio" name="selected_imagess" value="{{ $uploadSignature->upload_sig }}"
            checked
            style="margin-top: 10px; margin-right: 10px;">
        <img height="150px" src="{{ asset('storage/signatures/' . $uploadSignature->upload_sig) }}"
            alt="" class="img-fluid mt-5 pt-5">
        <div style="position: absolute; top: 10px; right: 10px; cursor: pointer;">
            <i class="fas fa-ellipsis-v" data-toggle="dropdown"></i>
            <div class="dropdown-menu">
                {{-- <a class="dropdown-item" href="#">Edit</a> --}}
                <a class="dropdown-item delete-btn" href="#"
                    data-image="{{ $uploadSignature->upload_sig }}">Delete</a>
            </div>
        </div>
    </div>
    </div>
@empty
@endforelse