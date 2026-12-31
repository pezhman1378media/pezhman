@extends('layouts.app')

@section('content')

<h1>{{__('message.message',['name'=>'پژمان'])}}</h1>
<h1>{{trans_choice('message.cars',35)}}</h1>

@endsection