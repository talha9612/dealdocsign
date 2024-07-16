@php($selectedImage = null)
                            @php($counter = 0)
                            @forelse ($drawSignatures as $drawSign)
                                @if (!empty($drawSign->drawn_sig))
                                    @if ($counter % 2 == 0 && $counter != 0)
                        </div>
                        <div style="display: flex;">
                            @endif
                            <div
                                style="border: 1px solid #CED4DA; border-radius: 4px; padding: 10px; margin: 10px; margin-left: -5px; position: relative;">
                                <input type="radio" name="selected_image" value="{{ $drawSign->drawn_sig }}"
                                    @if ($counter == 0) checked @endif
                                    style="margin-top: 10px; margin-right: 10px;">
                                <img height="100px" src="{{ asset('signatures/' . $drawSign->drawn_sig) }}"
                                    alt="" class="img-fluid mt-5 pt-5">
                                <div style="position: absolute; top: 10px; right: 10px; cursor: pointer;">
                                    <i class="fas fa-ellipsis-v" data-toggle="dropdown"></i>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="#">Edit</a>
                                        <a class="dropdown-item delete-btn" href="#"
                                            data-image="{{ $drawSign->drawn_sig }}">Delete</a>
                                    </div>
                                </div>
                            </div>
                            @php($counter++)
                            @endif
                        @empty
                            <div style="padding: 10px;">
                                <small>No signature found</small>
                            </div>
                            @endforelse