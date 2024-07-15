@extends('layouts.app')
@section('content')
    <div class="main-content">
        <div class="signature-section">
            <a href="{{ route('add.signature') }}">
                <div class="sign-box">
                    <img src="{{ asset('assets/img/send-sign.png') }}" alt="">
                    <h3>Send For Signature</h3>
                </div>
            </a>
            <a href="{{ route('self.signature') }}">
                <div class="sign-box">
                    <img src="{{ asset('assets/img/self-sign.png') }}" alt="">
                    <h3>Sign yourself</h3>
                </div>

            </a>
        </div>
        <h2>Documents</h2>
        <div class="documents-sections">
            <div class="awaiting doc-box">
                <div class="icon" style="background: rgb(255, 214, 209);">
                    <i class="fas fa-clock" style="color: red;"></i>
                </div>
                <div class="box-title">
                    <div class="number" style="color: red;">
                        {{ $total }}
                    </div>
                    <p>Total</p>
                </div>
            </div>
            <div class="waiting-other doc-box">
                <div class="icon" style="background: rgb(255, 232, 209);">
                    <i class="fas fa-clock" style="color: rgb(255, 176, 99);"></i>
                </div>
                <div class="box-title">
                    <div class="number" style="color: rgb(255, 176, 99);">
                        {{ $pending }}
                    </div>
                    <p>Waiting For others</p>
                </div>
            </div>
            <div class="completed doc-box">
                <div class="icon" style="background: rgb(195, 250, 242);">
                    <i class="fas fa-clock" style="color: rgb(0, 194, 167);"></i>
                </div>
                <div class="box-title">
                    <div class="number" style="color: rgb(0, 194, 167);">
                        {{ $completed }}
                    </div>
                    <p>Completed</p>
                </div>
            </div>
        </div>


    </div>
@endsection
