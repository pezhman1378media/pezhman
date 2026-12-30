@extends('layouts.app')


@section('content')
  @if(count($people))
	  <ul class="container" dir="rtl">
	  @foreach($people as $person)
	  <li>{{$person}}</li>
      @endforeach
  </ul>
  @endif
@endsection