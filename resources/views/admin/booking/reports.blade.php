@extends('admin.layouts.app')
@section('panel')
<div class="row mb-none-30">
    
    {{-- All Bookings --}}
    <div class="col-lg-4 col-md-6 col-sm-6 mb-30">
        <a href="{{ route('admin.booking.all') }}" class="widget-two box--shadow2 b-radius--5 bg--primary">
            <div class="widget-two__content">
                <h2 class="text-white">All</h2>
                <p class="text-white">All Bookings</p>
            </div>
            <div class="widget-two__icon b-radius--5 bg--primary">
                <i class="las la-list"></i>
            </div>
        </a>
    </div>

    {{-- Todays Booked --}}
    <div class="col-lg-4 col-md-6 col-sm-6 mb-30">
        <a href="{{ route('admin.booking.todays.booked') }}" class="widget-two box--shadow2 b-radius--5 bg--info">
            <div class="widget-two__content">
                <h2 class="text-white">Today</h2>
                <p class="text-white">Todays Booked</p>
            </div>
            <div class="widget-two__icon b-radius--5 bg--info">
                <i class="las la-calendar-check"></i>
            </div>
        </a>
    </div>

    {{-- Active Bookings --}}
  <div class="col-lg-4 col-md-6 col-sm-6 mb-30">
        <a href="{{ route('admin.booking.active') }}" class="widget-two box--shadow2 b-radius--5 bg--success">
            <div class="widget-two__content">
                <h2 class="text-white">Active</h2>
                <p class="text-white">Active Bookings</p>
            </div>
            <div class="widget-two__icon b-radius--5 bg--success">
                <i class="las la-door-open"></i>
            </div>
        </a>
    </div>

    {{-- Check-Out Bookings --}}
    <div class="col-lg-4 col-md-6 col-sm-6 mb-30">
        <a href="{{ route('admin.booking.todays.checkout') }}" class="widget-two box--shadow2 b-radius--5 bg--secondary">
            <div class="widget-two__content">
                <h2 class="text-white">History</h2>
                <p class="text-white">Checked Out</p>
            </div>
            <div class="widget-two__icon b-radius--5 bg--secondary">
                <i class="las la-history"></i>
            </div>
        </a>
    </div>

    {{-- Refundable --}}
    <div class="col-lg-4 col-md-6 col-sm-6 mb-30">
        <a href="{{ route('admin.booking.refundable') }}" class="widget-two box--shadow2 b-radius--5 bg--warning">
            <div class="widget-two__content">
                <h2 class="text-white">Refund</h2>
                <p class="text-white">Refundable</p>
            </div>
            <div class="widget-two__icon b-radius--5 bg--warning">
                <i class="las la-undo-alt"></i>
            </div>
        </a>
    </div>

    {{-- Canceled --}}
   <div class="col-lg-4 col-md-6 col-sm-6 mb-30">
        <a href="{{ route('admin.booking.canceled.list') }}" class="widget-two box--shadow2 b-radius--5 bg--danger">
            <div class="widget-two__content">
                <h2 class="text-white">Canceled</h2>
                <p class="text-white">Canceled Bookings</p>
            </div>
            <div class="widget-two__icon b-radius--5 bg--danger">
                <i class="las la-times-circle"></i>
            </div>
        </a>
    </div>

</div>
@endsection