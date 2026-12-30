@extends('layouts.app')

@section('content')

<ul>

@foreach($posts as $post)
<div style="background-color:gray;" class="image-container col-sm-2">
<img class="img-responsive" height="50px" width="50px" src="{{$post->path}}">
</div>

<li>
<a href="{{route('posts.show',$post->id)}}">{{$post->title}}</a>
</li>
<span>{{$post->user->name}}</span>
@endforeach

</ul>

@endsection