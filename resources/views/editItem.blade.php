@extends('layouts.layout')
@section('jsScripts')
	<script src="/vendor/jquery/jquery.min.js"></script>
	<script src="/vendor/jquery-ui/jquery-ui.min.js"></script>
	<script src="/js/manageItems.js"></script>

	<link rel="stylesheet" href="/vendor/jquery-ui/jquery-ui.min.css" />
	<link rel="stylesheet" href="/css/manageItems.css" />
@endsection
@section('content')
	<!--<form action='items' method='POST'></form>-->
	{!! Form::open(array('url' => 'updateitem', 'method' => 'POST')) !!}

	<label id="itemNumberLabel">Item Number:</label>
	{!! Form::text('itemNumber', $itemInfo->id, array('id' => 'itemNumber', 'class' => 'itemNumber', 'readonly' => 'true')) !!}
	<br />
	<label id="nameLabel">Name:</label>
	{!! Form::text('itemName', $itemInfo->name, array('id' => 'itemName', 'class' => 'itemName')) !!}
	<br />
	<label id="slotLocationLabel">Slot Location</label>
	{!! Form::text('slotLocation', $itemInfo->slot_location, array('id' => 'slotLocation', 'class' => 'slotLocation')) !!}
	<br />
	<label id="packSizeLabel">Pack Size</label>
	{!! Form::text('packSize', $itemInfo->pack, array('id' => 'packSize', 'class' => 'packSize')) !!}
	
	{!! Form::submit('Save', array('id' => 'saveButton', 'class' => 'saveButton')) !!}
	{!! Form::close() !!}

	{{-- New in 2026: the delete button the original README said there wasn't time for. --}}
	{!! Form::open(array('url' => 'deleteitem', 'method' => 'POST', 'id' => 'deleteitem')) !!}
	{!! Form::hidden('id', $itemInfo->id) !!}
	{!! Form::submit('Delete', array('id' => 'deleteButton', 'class' => 'deleteButton')) !!}
	{!! Form::close() !!}
	@if(Session::has('error_message'))
    <div class="error_message" id="error_message">
        {{ Session::get('error_message') }}
        <button id="dismiss_error" class="dismiss_error">Dismiss</button>
    </div>
	@endif
@endsection