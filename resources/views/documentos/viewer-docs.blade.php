@extends('layouts.app')

@section('content')
<div style="height: 90vh;">
    <iframe
        src="https://docs.google.com/gview?url={{ urlencode($url) }}&embedded=true"
        style="width:100%; height:100%; border:none;">
    </iframe>
</div>
@endsection
